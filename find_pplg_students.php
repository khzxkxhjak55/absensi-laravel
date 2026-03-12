<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SchoolClass;
use App\Models\Student;

$classes = SchoolClass::where('name', 'like', '%PPLG%')->get();

$output = "";
if ($classes->isNotEmpty()) {
    foreach ($classes as $class) {
        $output .= "=== Class: {$class->name} (ID: {$class->id}) ===\n";
        $students = Student::where('class_id', $class->id)->with('user')->limit(2)->get();
        if ($students->isNotEmpty()) {
            foreach ($students as $s) {
                $output .= "Name: {$s->user->name}\n";
                $output .= "Username/NISN: " . ($s->username ?: 'N/A') . "\n";
                $output .= "Email: {$s->user->email}\n";
                $output .= "Password: password\n";
                $output .= "------------------------\n";
            }
        } else {
            $output .= "No students found in this class.\n";
        }
        $output .= "\n";
    }
} else {
    $output .= "No PPLG classes found.\n";
}

file_put_contents('find_pplg_output.txt', $output);
echo "Output written to find_pplg_output.txt\n";
