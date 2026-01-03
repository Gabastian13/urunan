<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $comp = new App\Livewire\AdminDashboard();
    $comp->mount();
    $stats = $comp->getStatsProperty();
    echo "STATS:\n";
    print_r($stats);
} catch (\Throwable $e) {
    echo "ERROR TYPE: " . get_class($e) . "\n";
    echo "ERROR MESSAGE: " . $e->getMessage() . "\n";
    if ($e->getPrevious()) {
        echo "PREVIOUS: " . get_class($e->getPrevious()) . " - " . $e->getPrevious()->getMessage() . "\n";
    }
    echo "FILE: {$e->getFile()} on line {$e->getLine()}\n";
    echo "TRACE:\n" . $e->getTraceAsString() . "\n";
}
