<?php
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Student;

$output = "";
$output .= "--- SCHOOL CLASSES ---\n";
foreach(SchoolClass::all() as $class) {
    $output .= "ID: {$class->id} - Name: {$class->name}\n";
}

$output .= "\n--- ACTIVE ATTENDANCE SESSIONS ---\n";
$activeAttendances = Attendance::with(['schoolClass', 'teacher.user', 'subject'])->where('status', 'active')->get();
foreach($activeAttendances as $att) {
    $output .= "ID: {$att->id} - Class: {$att->schoolClass->name} (ID: {$att->class_id}) - Subject: {$att->subject->name} - Teacher: {$att->teacher->user->name}\n";
}

$output .= "\n--- SISWA (STUDENTS) ---\n";
$students = Student::with('user', 'schoolClass')->limit(20)->get();
foreach($students as $s) {
    $className = $s->schoolClass ? $s->schoolClass->name : 'No Class';
    $output .= "User: {$s->user->name} (ID: {$s->user->id}) - Class: {$className} (ID: {$s->class_id})\n";
}

file_put_contents('debug_output.txt', $output);
echo "Output written to debug_output.txt\n";
