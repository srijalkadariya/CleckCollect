<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "\n✓ Testing User Registration\n";
echo str_repeat("=", 50) . "\n\n";

try {
    // Create test user
    $testEmail = 'testuser' . time() . '@cleckcollect.com';
    
    User::create([
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => $testEmail,
        'password_hash' => Hash::make('TestPassword123!'),
        'role' => 'customer',
        'is_active' => 1,
    ]);
    
    // Refetch to get ID
    $user = User::where('email', $testEmail)->first();
    
    echo "✓ Registration works!\n";
    echo "  User ID: {$user->user_id}\n";
    echo "  Email: {$user->email}\n";
    echo "  Role: {$user->role}\n\n";
    
} catch (\Exception $e) {
    echo "✗ Registration failed:\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
