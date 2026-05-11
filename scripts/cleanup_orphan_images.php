<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$used = \Illuminate\Support\Facades\DB::table('products')
    ->whereNotNull('image')
    ->pluck('image')
    ->all();

$usedLookup = array_flip($used);
$dir = __DIR__ . '/../storage/app/public/products';

if (!is_dir($dir)) {
    echo "No directory: {$dir}\n";
    exit(0);
}

$files = array_filter(glob($dir . '/*'), 'is_file');
$deleted = 0;

foreach ($files as $file) {
    $relative = 'products/' . basename($file);

    if (!isset($usedLookup[$relative])) {
        unlink($file);
        echo "Deleted: {$relative}\n";
        $deleted++;
    }
}

echo "Total deleted: {$deleted}\n";
