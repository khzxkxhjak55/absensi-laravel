<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('name', 'like', '%Eva Yuliani%')->with('teacher')->first();

if ($user) {
    echo "--- TEACHER INFO ---\n";
    echo "ID: " . $user->id . "\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Role: " . $user->role . "\n";
    echo "Teacher ID: " . ($user->teacher ? $user->teacher->id : 'Not a teacher record') . "\n";
    echo "Default Password: password\n";
} else {
    echo "User 'Eva Yuliani' not found.\n";
}
