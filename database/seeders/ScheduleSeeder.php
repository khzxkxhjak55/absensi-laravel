<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schedule::truncate();
        
        $classes = SchoolClass::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();

        if ($classes->isEmpty() || $teachers->isEmpty() || $subjects->isEmpty()) {
            return;
        }

        $timeBlocks = [
            ['start' => '07:00:00', 'end' => '08:30:00'],
            ['start' => '08:30:00', 'end' => '10:00:00'],
            // Break 10:00 - 10:30
            ['start' => '10:30:00', 'end' => '12:00:00'],
            // Break 12:00 - 13:00
            ['start' => '13:00:00', 'end' => '15:00:00'],
        ];

        $teacherSchedules = []; // track teacher assignments: teacher_id => [day => [block_index => true]]

        foreach ($classes as $class) {
            // Get teachers assigned to this class
            $classAssignments = DB::table('teacher_subject_class')
                ->where('class_id', $class->id)
                ->get();

            // If empty, create some initial random assignments
            if ($classAssignments->isEmpty()) {
                for ($i = 0; $i < 3; $i++) {
                    DB::table('teacher_subject_class')->insert([
                        'teacher_id' => $teachers->random()->id,
                        'subject_id' => $subjects->random()->id,
                        'class_id' => $class->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $classAssignments = DB::table('teacher_subject_class')->where('class_id', $class->id)->get();
            }

            for ($day = 1; $day <= 5; $day++) { // Monday to Friday
                foreach ($timeBlocks as $blockIndex => $block) {
                    
                    $assigned = false;
                    $shuffledAssignments = $classAssignments->shuffle();

                    foreach ($shuffledAssignments as $assignment) {
                        $tId = $assignment->teacher_id;
                        
                        if (!isset($teacherSchedules[$tId][$day][$blockIndex])) {
                            // Teacher is free
                            Schedule::create([
                                'teacher_id' => $tId,
                                'subject_id' => $assignment->subject_id,
                                'class_id' => $class->id,
                                'day_of_week' => $day,
                                'start_time' => $block['start'],
                                'end_time' => $block['end'],
                            ]);
                            
                            $teacherSchedules[$tId][$day][$blockIndex] = true;
                            $assigned = true;
                            break;
                        }
                    }
                    
                    if (!$assigned) {
                        // Force a random free teacher to avoid empty slots
                        foreach ($teachers->shuffle() as $randTeacher) {
                            if (!isset($teacherSchedules[$randTeacher->id][$day][$blockIndex])) {
                                $randSubject = $subjects->random();
                                
                                Schedule::create([
                                    'teacher_id' => $randTeacher->id,
                                    'subject_id' => $randSubject->id,
                                    'class_id' => $class->id,
                                    'day_of_week' => $day,
                                    'start_time' => $block['start'],
                                    'end_time' => $block['end'],
                                ]);

                                $teacherSchedules[$randTeacher->id][$day][$blockIndex] = true;
                                break;
                            }
                        }
                    }
                }
            }
        }
    }
}
