<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Teachers
        $teacherUser1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@school.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        $teacher1 = Teacher::create([
            'user_id' => $teacherUser1->id,
            'nip' => '198501012010011001',
        ]);

        $teacherUser2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@school.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        $teacher2 = Teacher::create([
            'user_id' => $teacherUser2->id,
            'nip' => '199002022015022002',
        ]);

        // Create Classes
        $class1 = SchoolClass::create(['name' => 'X IPA 1', 'grade' => '10']);
        $class2 = SchoolClass::create(['name' => 'XI IPS 1', 'grade' => '11']);

        // Create Subjects
        $math = Subject::create(['name' => 'Matematika']);
        $eng = Subject::create(['name' => 'Bahasa Inggris']);
        $physics = Subject::create(['name' => 'Fisika']);

        // Assign Teachers to Subjects and Classes
        // Budi teaches Math in X IPA 1
        $teacher1->subjects()->attach($math->id, ['class_id' => $class1->id]);
        
        // Siti teaches English in X IPA 1 and XI IPS 1
        $teacher2->subjects()->attach($eng->id, ['class_id' => $class1->id]);
        $teacher2->subjects()->attach($eng->id, ['class_id' => $class2->id]);

        // Create Students
        // Siswa 1 in X IPA 1
        $studentUser1 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@school.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        Student::create([
            'user_id' => $studentUser1->id,
            'class_id' => $class1->id,
            'nis' => '2024001',
        ]);

        // Siswa 2 in X IPA 1
        $studentUser2 = User::create([
            'name' => 'Bunga Citra',
            'email' => 'bunga@school.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        Student::create([
            'user_id' => $studentUser2->id,
            'class_id' => $class1->id,
            'nis' => '2024002',
        ]);

        // Siswa 3 in XI IPS 1
        $studentUser3 = User::create([
            'name' => 'Candra Wijaya',
            'email' => 'candra@school.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
        Student::create([
            'user_id' => $studentUser3->id,
            'class_id' => $class2->id,
            'nis' => '2023001',
        ]);
    }
}
