<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SchoolClass;
use App\Models\Student;

$className = 'XII MPLB-MP 2';
$class = SchoolClass::where('name', $className)->first();

$output = "";
if ($class) {
    $output .= "Class: " . $class->name . " (ID: " . $class->id . ")\n";
    $students = Student::where('class_id', $class->id)->with('user')->limit(3)->get();
    
    if ($students->isNotEmpty()) {
        foreach($students as $s) {
            $output .= "--- STUDENT ---\n";
            $output .= "Name: " . $s->user->name . "\n";
            $output .= "Username/NISN: " . ($s->username ?: 'N/A') . "\n";
            $output .= "Email: " . $s->user->email . "\n";
            $output .= "Password: password\n";
        }
    } else {
        $output .= "No students found in class '$className'.\n";
    }
} else {
    $output .= "Class '$className' not found.\n";
}
file_put_contents('find_student_output.txt', $output);
echo "Output written to find_student_output.txt\n";
