<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AssignRandomClasses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-random-classes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Randomly assign one class and one subject to every teacher';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $teachers = \App\Models\Teacher::all();
        $classes = \App\Models\SchoolClass::all();
        $subjects = \App\Models\Subject::all();

        if ($teachers->isEmpty() || $classes->isEmpty() || $subjects->isEmpty()) {
            $this->error('Missing teachers, classes, or subjects. Please sync data first.');
            return;
        }

        $this->info('Assigning random classes to ' . $teachers->count() . ' teachers...');

        foreach ($teachers as $teacher) {
            $randomClass = $classes->random();
            $randomSubject = $subjects->random();

            // Clear existing if any (optional, but good for clean state)
            \DB::table('teacher_subject_class')->where('teacher_id', $teacher->id)->delete();

            // Assign
            $teacher->subjects()->attach($randomSubject->id, ['class_id' => $randomClass->id]);
            
            $this->line("Teacher [{$teacher->user->name}] assigned to [{$randomClass->name}] - Subject: [{$randomSubject->name}]");
        }

        $this->info('All teachers have been assigned a random class.');
    }
}
