<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$password = 'password123';
$hash = Hash::make($password);

$traders = [
    ['first_name' => 'Butcher', 'last_name' => 'Bob',     'email' => 'butcher@cleckcollect.test',  'shop_name' => 'Bobs Butchery',       'shop_type' => 'butcher'],
    ['first_name' => 'Green',   'last_name' => 'Grocer',  'email' => 'green@cleckcollect.test',    'shop_name' => 'Green Grocers',       'shop_type' => 'greengrocer'],
    ['first_name' => 'Fish',    'last_name' => 'Monger',  'email' => 'fish@cleckcollect.test',     'shop_name' => 'Fishy Business',      'shop_type' => 'fishmonger'],
    ['first_name' => 'Baker',   'last_name' => 'Betty',   'email' => 'baker@cleckcollect.test',    'shop_name' => 'Bettys Bakery',       'shop_type' => 'bakery'],
    ['first_name' => 'Deli',    'last_name' => 'Dave',    'email' => 'deli@cleckcollect.test',     'shop_name' => 'Daves Delicatessen',  'shop_type' => 'delicatessen'],
];

echo "Creating 5 traders...\n";

foreach ($traders as $t) {
    $existing = DB::table('users')->where('email', $t['email'])->first();
    if ($existing) {
        echo "SKIP: {$t['email']} already exists (user_id={$existing->user_id})\n";
        continue;
    }

    $maxUserId = DB::table('users')->max('user_id') ?? 0;
    $userId = $maxUserId + 1;

    DB::table('users')->insert([
        'user_id'       => $userId,
        'first_name'    => $t['first_name'],
        'last_name'     => $t['last_name'],
        'email'         => $t['email'],
        'password_hash' => $hash,
        'role'          => 'trader',
        'is_active'     => 1,
        'created_at'    => now(),
    ]);

    $maxShopId = DB::table('shops')->max('shop_id') ?? 0;
    $shopId = $maxShopId + 1;

    DB::table('shops')->insert([
        'shop_id'    => $shopId,
        'trader_id'  => $userId,
        'shop_name'  => $t['shop_name'],
        'shop_type'  => $t['shop_type'],
        'is_active'  => 1,
        'created_at' => now(),
    ]);

    echo "CREATED: {$t['email']} (user_id=$userId, shop_id=$shopId, shop={$t['shop_name']})\n";
}

echo "\nDone! All traders use password: $password\n";
