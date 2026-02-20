<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\AttendanceDetail;

class MarkAbsentStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absent {--dry-run : Run without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically mark students as Alpa (absent) for sessions they missed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        // Find all attendance sessions that have ended
        $endedSessions = Attendance::where('end_time', '<', now())
            ->orWhere(function($q) {
                $q->whereNull('end_time')
                  ->where('date', '<', now()->subHours(12)->toDateString());
            })
            ->with(['schoolClass.students'])
            ->get();

        $totalMarked = 0;

        foreach ($endedSessions as $attendance) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($attendance, $isDryRun, &$totalMarked) {
                // Get all students in this class
                $classStudents = $attendance->schoolClass->students;
                
                // Get students who already have attendance records (including manual izin/sakit)
                $recordedStudentIds = $attendance->details()
                    ->lockForUpdate()
                    ->pluck('student_id')
                    ->toArray();
                
                // Find students who haven't been recorded
                $absentStudents = $classStudents->whereNotIn('id', $recordedStudentIds);
                
                foreach ($absentStudents as $student) {
                    if (!$isDryRun) {
                        $attendance->details()->create([
                            'student_id' => $student->id,
                            'status' => 'alpa',
                            'ip_address' => null,
                            'user_agent' => 'Auto-marked by system (MarkAbsentStudents)',
                        ]);
                    }
                    
                    $totalMarked++;
                    $this->info("Marked {$student->user->name} as Alpa for {$attendance->subject->name} on {$attendance->date}");
                }
            });
        }

        if ($isDryRun) {
            $this->warn("DRY RUN: Would have marked {$totalMarked} students as Alpa");
        } else {
            $this->info("Successfully marked {$totalMarked} students as Alpa");
        }

        return Command::SUCCESS;
    }
}

