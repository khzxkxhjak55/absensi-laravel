<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$teacher = \App\Models\Teacher::with('user', 'classes')->whereHas('classes')->first();
$student = \App\Models\Student::with('user', 'schoolClass')->first();

if ($teacher) {
    echo "TEACHER:\n";
    echo "Name: " . $teacher->user->name . "\n";
    echo "Username (NIP): " . $teacher->user->username . "\n";
    echo "Class: " . ($teacher->classes->first()->name ?? 'N/A') . "\n\n";
}

if ($student) {
    echo "STUDENT:\n";
    echo "Name: " . $student->user->name . "\n";
    echo "Username (NISN): " . $student->user->username . "\n";
    echo "Class: " . ($student->schoolClass->name ?? 'N/A') . "\n";
}
echo "\nPassword for all: password\n";
