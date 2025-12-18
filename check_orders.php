<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orders = DB::table('orders')
    ->select('id', 'service_id', 'service_name', 'created_at')
    ->orderBy('id', 'desc')
    ->limit(5)
    ->get();

echo "Latest Orders:\n";
echo "==============\n\n";

foreach ($orders as $order) {
    echo "Order ID: {$order->id}\n";
    echo "Service ID: {$order->service_id}\n";
    echo "Service Name: {$order->service_name}\n";
    echo "Created: {$order->created_at}\n";
    echo "-------------------\n";
}
