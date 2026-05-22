<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$c = DB::table('sensor_readings')->count();
echo "Readings count: $c\n";

if ($c > 0) {
    $r = DB::table('sensor_readings')->orderBy('recorded_at', 'desc')->first();
    echo "Latest: " . json_encode($r) . "\n";
}
