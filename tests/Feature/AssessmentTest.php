<?php

namespace Tests\Feature;

use App\Models\AssessmentCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;

class AssessmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function only_admin_can_manage_categories()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $guru = User::factory()->create(['role' => 'guru']);

        $categoryData = ['nama_kategori' => 'Integritas', 'bobot' => 5];

        // Guru should fail
        $this->actingAs($guru)
            ->post(route('admin.assessments.categories.store'), $categoryData)
            ->assertStatus(403);

        // Admin should succeed
        $this->actingAs($admin)
            ->post(route('admin.assessments.categories.store'), $categoryData)
            ->assertRedirect();
        
        $this->assertDatabaseHas('assessment_categories', ['nama_kategori' => 'Integritas']);
    }

    /** @test */
    public function guru_can_submit_assessment_with_valid_scores()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $teacher = Teacher::create(['user_id' => $user->id, 'nip' => '123456']);
        $class = SchoolClass::create(['name' => 'X IPA 1', 'grade' => '10', 'wali_kelas_id' => $teacher->id]);
        
        $siswaUser = User::factory()->create(['role' => 'siswa']);
        $student = Student::create(['user_id' => $siswaUser->id, 'class_id' => $class->id, 'nis' => '789']);
        
        $category = AssessmentCategory::create(['nama_kategori' => 'Disiplin', 'bobot' => 2]);

        $evaluationData = [
            'siswa_id' => $siswaUser->id,
            'scores' => [
                $category->id => 4
            ],
            'general_notes' => 'Good progress'
        ];

        $this->actingAs($user)
            ->post(route('guru.assessments.store', ['action' => 'save']), $evaluationData)
            ->assertRedirect(route('guru.assessments.index'));

        $this->assertDatabaseHas('assessments', [
            'siswa_id' => $siswaUser->id, 
            'guru_id' => $user->id,
            'general_notes' => 'Good progress'
        ]);
        $this->assertDatabaseHas('assessment_details', ['score' => 4]);
    }

    /** @test */
    public function guru_cannot_assess_student_from_different_class()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $teacher = Teacher::create(['user_id' => $user->id, 'nip' => '123456']);
        
        $otherTeacherUser = User::factory()->create(['role' => 'guru']);
        $otherTeacher = Teacher::create(['user_id' => $otherTeacherUser->id, 'nip' => '654321']);
        $class = SchoolClass::create(['name' => 'X IPA 1', 'grade' => '10', 'wali_kelas_id' => $otherTeacher->id]);
        
        $siswaUser = User::factory()->create(['role' => 'siswa']);
        $student = Student::create(['user_id' => $siswaUser->id, 'class_id' => $class->id, 'nis' => '789']);
        
        $category = AssessmentCategory::create(['nama_kategori' => 'Disiplin', 'bobot' => 2]);

        $evaluationData = [
            'siswa_id' => $siswaUser->id,
            'scores' => [
                $category->id => 4
            ]
        ];

        $this->actingAs($user)
            ->post(route('guru.assessments.store'), $evaluationData)
            ->assertRedirect(route('guru.assessments.index'))
            ->assertSessionHas('error');
    }

    /** @test */
    public function guru_can_use_save_and_next_functionality()
    {
        $user = User::factory()->create(['role' => 'guru']);
        $teacher = Teacher::create(['user_id' => $user->id, 'nip' => '123456']);
        $class = SchoolClass::create(['name' => 'X IPA 1', 'grade' => '10', 'wali_kelas_id' => $teacher->id]);
        
        $siswa1 = User::factory()->create(['role' => 'siswa']);
        Student::create(['user_id' => $siswa1->id, 'class_id' => $class->id, 'nis' => '001']);
        
        $siswa2 = User::factory()->create(['role' => 'siswa']);
        Student::create(['user_id' => $siswa2->id, 'class_id' => $class->id, 'nis' => '002']);
        
        $category = AssessmentCategory::create(['nama_kategori' => 'Disiplin', 'bobot' => 2]);

        $evaluationData = [
            'siswa_id' => $siswa1->id,
            'scores' => [
                $category->id => 5
            ],
            'action' => 'save_and_next'
        ];

        $this->actingAs($user)
            ->post(route('guru.assessments.store'), $evaluationData)
            ->assertRedirect(route('guru.assessments.create', $siswa2));
    }

    /** @test */
    public function assessment_score_must_be_between_1_and_5()
    {
        $user = User::factory()->create(['role' => 'guru']);
        Teacher::create(['user_id' => $user->id, 'nip' => '123456']);
        $siswa = User::factory()->create(['role' => 'siswa']);
        $category = AssessmentCategory::create(['nama_kategori' => 'Disiplin', 'bobot' => 2]);

        $invalidData = [
            'siswa_id' => $siswa->id,
            'scores' => [
                $category->id => 10 // Invalid score
            ]
        ];

        $this->actingAs($user)
            ->post(route('guru.assessments.store'), $invalidData)
            ->assertSessionHasErrors('scores.' . $category->id);
    }
}
