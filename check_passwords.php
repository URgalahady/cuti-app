<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

$kernel = app()->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\User;

$emails = [
    'admin@example.com',
    'manager@example.com',
    'hrd@example.com',
    'karyawan@example.com',
];

foreach ($emails as $email) {
    $user = User::where('email', $email)->first();
    echo $email . ' => ';
    if (! $user) {
        echo "MISSING\n";
        continue;
    }
    echo Hash::check('password', $user->password) ? "OK\n" : "BAD\n";
}
