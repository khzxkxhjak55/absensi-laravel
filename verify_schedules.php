<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$schedules = \App\Models\Schedule::with(['teacher.user', 'schoolClass', 'subject'])
    ->orderBy('day_of_week')
    ->orderBy('start_time')
    ->take(15)
    ->get();

foreach ($schedules as $s) {
    echo "Day {$s->day_of_week} | {$s->start_time} - {$s->end_time} | ";
    echo "Class: " . ($s->schoolClass->name ?? '?') . " | ";
    echo "Subject: " . ($s->subject->name ?? '?') . " | ";
    echo "Teacher: " . ($s->teacher->user->name ?? '?') . "\n";
}
