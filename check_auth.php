<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';
$kernel = app()->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

$tests = [
    ['login' => 'admin@example.com', 'password' => 'password'],
    ['login' => 'admin', 'password' => 'password'],
    ['login' => 'manager@example.com', 'password' => 'password'],
    ['login' => 'manager', 'password' => 'password'],
    ['login' => 'hrd@example.com', 'password' => 'password'],
    ['login' => 'hrd', 'password' => 'password'],
    ['login' => 'karyawan@example.com', 'password' => 'password'],
    ['login' => 'karyawan', 'password' => 'password'],
];

foreach ($tests as $test) {
    $credentials = ['password' => $test['password']];
    if (filter_var($test['login'], FILTER_VALIDATE_EMAIL)) {
        $credentials['email'] = $test['login'];
    } else {
        $credentials['name'] = $test['login'];
    }
    $result = Auth::attempt($credentials);
    echo $test['login'] . ' => ' . ($result ? 'OK' : 'FAIL') . PHP_EOL;
    if ($result) {
        Auth::logout();
    }
}
