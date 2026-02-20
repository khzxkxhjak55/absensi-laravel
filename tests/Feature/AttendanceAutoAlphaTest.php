<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Subject;
use App\Services\AttendanceStateService;
use App\Enums\AttendanceStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceAutoAlphaTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_are_automatically_marked_as_alpa_when_session_is_closed()
    {
        // 1. Setup
        $teacherUser = User::factory()->create(['role' => 'guru']);
        $teacher = Teacher::create(['user_id' => $teacherUser->id, 'nip' => '12345']);
        
        $class = SchoolClass::create(['name' => 'X IPA 1', 'grade' => '10']);
        $subject = Subject::create(['name' => 'Matematika']);
        
        // 3 students in class
        $students = [];
        for ($i = 1; $i <= 3; $i++) {
            $user = User::factory()->create(['role' => 'siswa']);
            $students[] = Student::create([
                'user_id' => $user->id,
                'class_id' => $class->id,
                'nis' => 'STUD00' . $i
            ]);
        }

        $attendance = Attendance::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'date' => now()->toDateString(),
            'status' => AttendanceStatus::ACTIVE
        ]);

        // Student 1 scans (Hadir)
        $attendance->details()->create([
            'student_id' => $students[0]->id,
            'status' => 'hadir'
        ]);

        // 2. Action: Close Session
        $this->actingAs($teacherUser);
        $service = new AttendanceStateService();
        $service->close($attendance);

        // 3. Verification
        $this->assertEquals(AttendanceStatus::CLOSED, $attendance->fresh()->status);
        
        // Should have 3 details total
        $this->assertEquals(3, $attendance->details()->count());
        
        // Student 1 remains Hadir
        $this->assertEquals('hadir', $attendance->details()->where('student_id', $students[0]->id)->first()->status);
        
        // Student 2 and 3 should be Alpa
        $this->assertEquals('alpa', $attendance->details()->where('student_id', $students[1]->id)->first()->status);
        $this->assertEquals('alpa', $attendance->details()->where('student_id', $students[2]->id)->first()->status);
    }
}
