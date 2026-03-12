<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleFixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Wipe existing schedules to start fresh
        DB::table('schedules')->truncate();

        // 07:00 to 15:00, with 12:00-13:00 as a break
        $timeSlots = [
            ['start' => '07:00:00', 'end' => '08:00:00'],
            ['start' => '08:00:00', 'end' => '09:00:00'],
            ['start' => '09:00:00', 'end' => '10:00:00'],
            ['start' => '10:00:00', 'end' => '11:00:00'],
            ['start' => '11:00:00', 'end' => '12:00:00'],
            // BREAK 12:00 - 13:00
            ['start' => '13:00:00', 'end' => '14:00:00'],
            ['start' => '14:00:00', 'end' => '15:00:00'],
        ];

        // Mapping: Class ID -> Array of [Teacher, Subject]
        $classes = SchoolClass::with('teachers.subjects')->get();
        
        $teacherSchedules = []; // Track occupied slots for teachers [teacher_id][day][time_slot_index] => true

        foreach ($classes as $class) {
            
            // Gather all available subjects this class studies
            $availableSubjects = [];
            foreach ($class->teachers as $teacher) {
                foreach ($teacher->subjects as $subject) {
                    // Check if this teacher teaches this subject to this class
                    $teachesThisClass = DB::table('teacher_subject_class')
                        ->where('teacher_id', $teacher->id)
                        ->where('subject_id', $subject->id)
                        ->where('class_id', $class->id)
                        ->exists();
                        
                    if ($teachesThisClass) {
                        $availableSubjects[] = [
                            'teacher' => $teacher,
                            'subject' => $subject
                        ];
                    }
                }
            }
            
            if (empty($availableSubjects)) {
                continue; // No subjects configured for this class
            }

            // Shuffle available subjects so schedules aren't identical
            shuffle($availableSubjects);
            $subjectIndex = 0;

            // Fill Mon-Fri slots
            for ($day = 1; $day <= 5; $day++) {
                foreach ($timeSlots as $slotIndex => $timeSlot) {
                    
                    // We need to keep looking for a subject where the teacher is free at this slot
                    $attempts = 0;
                    $totalSubjects = count($availableSubjects);
                    
                    while ($attempts < $totalSubjects) {
                        $pair = $availableSubjects[$subjectIndex % $totalSubjects];
                        $teacher = $pair['teacher'];
                        $subject = $pair['subject'];
                        
                        $isTeacherFree = !isset($teacherSchedules[$teacher->id][$day][$slotIndex]);
                        
                        if ($isTeacherFree) {
                            // Assign
                            Schedule::create([
                                'teacher_id' => $teacher->id,
                                'class_id' => $class->id,
                                'subject_id' => $subject->id,
                                'day_of_week' => $day,
                                'start_time' => $timeSlot['start'],
                                'end_time' => $timeSlot['end'],
                            ]);
                            
                            $teacherSchedules[$teacher->id][$day][$slotIndex] = true;
                            
                            // Move to next subject for the next slot
                            $subjectIndex++;
                            break; 
                        }
                        
                        // If teacher busy, try the next subject/teacher
                        $subjectIndex++;
                        $attempts++;
                    }
                }
            }
        }
        
        $this->command->info('Successfully generated full schedules (Senin-Jumat, 07:00-15:00 with break) for all classes!');
    }
}
