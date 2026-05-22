<?php

// Test script to verify authentication endpoint

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create test request
$request = \Illuminate\Http\Request::create(
    '/api/auth/login',
    'POST',
    [],
    [],
    [],
    [
        'HTTP_CONTENT_TYPE' => 'application/json',
        'HTTP_X_CSRF_TOKEN' => 'test'
    ],
    json_encode([
        'email' => 'srijal@gmail.com',
        'password' => 'password123'
    ])
);

$response = $kernel->handle($request);

echo "Status: " . $response->status() . "\n";
echo "Response: " . $response->getContent() . "\n";

// Also test if user exists
echo "\n--- Checking if user exists ---\n";
$user = \App\Models\User::where('email', 'srijal@gmail.com')->first();
if ($user) {
    echo "User found: " . $user->email . "\n";
    echo "User ID: " . $user->user_id . "\n";
    echo "Role: " . $user->role . "\n";
} else {
    echo "User not found\n";
}
?>
