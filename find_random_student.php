<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SchoolClass;
use App\Models\Student;

$className = 'XII MPLB-MP 2';
$class = SchoolClass::where('name', $className)->first();

if ($class) {
    echo "Class: " . $class->name . " (ID: " . $class->id . ")\n";
    $students = Student::where('class_id', $class->id)->with('user')->limit(5)->get();
    
    if ($students->isNotEmpty()) {
        foreach($students as $student) {
            echo "--- STUDENT ---\n";
            echo "Name: " . $student->user->name . "\n";
            echo "NISN: " . ($student->username ?: 'N/A') . "\n";
            echo "Email: " . $student->user->email . "\n";
        }
    } else {
        echo "No students found in class '$className'.\n";
    }
} else {
    echo "Class '$className' not found.\n";
}
