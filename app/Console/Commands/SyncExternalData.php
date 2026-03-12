<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncExternalData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-external-data {--tahun=2025}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync teachers and students from ZieAPI';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tahun = $this->option('tahun');
        $this->info("Starting sync for year: $tahun");

        $this->syncClasses($tahun);
        $this->syncTeachers($tahun);
        $this->syncStudents($tahun);

        $this->info('Sync process finished.');
    }

    protected function syncClasses($tahun)
    {
        $this->info('Syncing Classes...');
        $response = \Http::get("https://zieapi.zielabs.id/api/getkelas?tahun=$tahun");
        
        if ($response->successful()) {
            $classes = $response->json()['data'] ?? [];
            $count = 0;
            foreach ($classes as $classData) {
                try {
                    \App\Models\SchoolClass::updateOrCreate(
                        ['external_id' => $classData['id']],
                        [
                            'name' => $classData['nama'],
                            'major' => $classData['jurusan'],
                            'grade' => substr($classData['nama'], 0, strpos($classData['nama'], ' ') ?: 2),
                        ]
                    );
                    $count++;
                } catch (\Exception $e) {
                    $this->warn('Failed to sync class: ' . ($classData['nama'] ?? 'Unknown') . ' - ' . $e->getMessage());
                }
            }
            $this->info($count . ' classes synced.');
        }
    }

    protected function syncTeachers($tahun)
    {
        $this->info('Syncing Teachers...');
        $response = \Http::get("https://zieapi.zielabs.id/api/getguru?tahun=$tahun");
        
        if ($response->successful()) {
            $teachers = $response->json();
            $count = 0;
            foreach ($teachers as $teacherData) {
                try {
                    $username = trim($teacherData['nip'] ?? '') ?: ($teacherData['guru_id'] ?? null);
                    if (!$username) continue;

                    $user = \App\Models\User::updateOrCreate(
                        ['username' => $username],
                        [
                            'name' => $teacherData['nama'] ?? 'Unknown',
                            'email' => trim($teacherData['email'] ?? '') ?: $username . '@zie.id',
                            'password' => \Hash::make('password'),
                            'role' => 'guru',
                        ]
                    );

                    \App\Models\Teacher::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'nip' => $teacherData['nip'] ?? null,
                            'external_id' => $teacherData['guru_id'] ?? null,
                        ]
                    );
                    $count++;
                } catch (\Exception $e) {
                    $this->warn('Failed to sync teacher: ' . ($teacherData['nama'] ?? 'Unknown') . ' - ' . $e->getMessage());
                }
            }
            $this->info($count . ' teachers synced.');
        }
    }

    protected function syncStudents($tahun)
    {
        $this->info('Syncing Students...');
        $response = \Http::get("https://zieapi.zielabs.id/api/getsiswa?tahun=$tahun");
        
        if ($response->successful()) {
            $studentsData = $response->json();
            $students = $studentsData['data'] ?? [];
            $count = 0;

            foreach ($students as $studentData) {
                try {
                    $username = trim($studentData['nisn'] ?? '') ?: ($studentData['peserta_didik_id'] ?? null);
                    if (!$username) continue;

                    $user = \App\Models\User::updateOrCreate(
                        ['username' => $username],
                        [
                            'name' => $studentData['nama'] ?? 'Unknown',
                            'email' => trim($studentData['email'] ?? '') ?: $username . '@zie.id',
                            'password' => \Hash::make('password'),
                            'role' => 'siswa',
                        ]
                    );

                    $schoolClass = \App\Models\SchoolClass::where('external_id', $studentData['rombel_id'] ?? null)->first();

                    \App\Models\Student::updateOrCreate(
                        ['user_id' => $user->id],
                        [
                            'nis' => $studentData['no_induk'] ?? null,
                            'nisn' => $studentData['nisn'] ?? null,
                            'external_id' => $studentData['peserta_didik_id'] ?? null,
                            'class_id' => $schoolClass ? $schoolClass->id : 1,
                        ]
                    );
                    $count++;
                } catch (\Exception $e) {
                    $this->warn('Failed to sync student: ' . ($studentData['nama'] ?? 'Unknown') . ' - ' . $e->getMessage());
                }
            }
            $this->info($count . ' students synced.');
        }
    }
}
