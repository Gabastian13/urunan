<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $payments = App\Models\Payment::limit(1)->get();
    echo "PAYMENTS:\n";
    var_dump($payments->toArray());
} catch (\Throwable $e) {
    echo "ERROR TYPE: " . get_class($e) . "\n";
    echo "ERROR MESSAGE: " . $e->getMessage() . "\n";
    echo "FILE: {$e->getFile()} on line {$e->getLine()}\n";
}

