<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceDetail;
use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Enums\AttendanceStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup base data
        $this->teacher = Teacher::factory()->create();
        $this->class = SchoolClass::factory()->create();
        $this->subject = Subject::factory()->create();
        $this->student = Student::factory()->create(['class_id' => $this->class->id]);
        
        $this->attendance = Attendance::create([
            'teacher_id' => $this->teacher->id,
            'class_id' => $this->class->id,
            'subject_id' => $this->subject->id,
            'date' => now()->toDateString(),
            'status' => 'active',
            'qr_token' => 'test-token-xyz',
            'qr_expires_at' => now()->addHour()
        ]);
    }

    /** @test */
    public function audit_logs_are_chained_forensically()
    {
        // Force creation of two audit entries
        AuditLog::create([
            'user_id' => $this->teacher->user_id,
            'action' => 'test_1',
            'model_type' => 'Test',
            'model_id' => 1,
            'ip_address' => '127.0.0.1'
        ]);

        AuditLog::create([
            'user_id' => $this->teacher->user_id,
            'action' => 'test_2',
            'model_type' => 'Test',
            'model_id' => 2,
            'ip_address' => '127.0.0.1'
        ]);

        $logs = AuditLog::orderBy('id', 'asc')->get();
        
        $this->assertEquals(2, $logs->count());
        $this->assertEquals('INITIAL_CHAIN', $logs[0]->prev_hash);
        $this->assertEquals($logs[0]->hash, $logs[1]->prev_hash);
    }

    /** @test */
    public function scan_is_idempotent_on_retries()
    {
        // Test idempotency: scanning twice should only record once
        // Use exact school coordinates to pass geofence
        $payload = [
            'token' => 'test-token-xyz',
            'lat' => -6.2088,
            'lng' => 106.8456,
            'accuracy' => 10,
            'gps_time' => now()->timestamp * 1000,
            'device_id' => 'test-device-123'
        ];

        // First scan - use signed URL as required by production hardening
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'siswa.attendance.mark', 
            now()->addMinutes(30),
            array_merge(['attendance' => $this->attendance->id], $payload)
        );
        
        $response1 = $this->actingAs($this->student->user)->get($url);
        
        $response1->assertRedirect();
        $this->assertEquals(1, AttendanceDetail::count(), "Attendance should have been recorded.");

        // Retry scan (simulate network glitch/double tap)
        $urlRetry = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'siswa.attendance.mark',
            now()->addMinutes(30),
            array_merge(['attendance' => $this->attendance->id], $payload)
        );
        $response2 = $this->actingAs($this->student->user)->get($urlRetry);

        $response2->assertRedirect();
        $response2->assertSessionHas('info', 'Anda sudah melakukan absensi untuk sesi ini sebelumnya.');
        $this->assertEquals(1, AttendanceDetail::count());
    }

    /** @test */
    public function atomic_state_service_prevents_invalid_transitions()
    {
        $service = app(\App\Services\AttendanceStateService::class);
        
        // Current status is 'active'
        // Trying to start an already active session should fail
        $this->expectException(\Exception::class);
        $service->start($this->attendance);
    }
}
