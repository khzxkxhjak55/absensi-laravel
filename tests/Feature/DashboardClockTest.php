<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardClockTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_clock_element()
    {
        $this->withoutExceptionHandling();
        
        // Setup Teacher
        $user = User::factory()->create(['role' => 'guru']);
        $teacher = Teacher::create(['user_id' => $user->id, 'nip' => '12345678']);
        
        // Act: Visit dashboard
        $response = $this->actingAs($user)->get(route('guru.dashboard'));

        // Assert
        $response->assertStatus(200);
        $response->assertSee('realtime-clock'); // Check for ID
        $response->assertSee('WIB'); // Check for static text
        $response->assertSee('⏰'); // Check for icon
    }
}
