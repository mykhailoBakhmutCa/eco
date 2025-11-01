<?php
declare(strict_types=1);

use App\Services\ExportService;

/** @var ExportService $exporter */
$exporter = require 'bootstrap.php';

$products = [
    'csv' => [
        ['code' => 'P1', 'name' => 'Product 1', 'price' => 100],
        ['code' => 'P2', 'name' => 'Product 2', 'price' => 200],
    ],
    'json' => [
        ['code' => 'P3', 'name' => 'Product 3', 'price' => 300],
        ['code' => 'P4', 'name' => 'Product 4', 'price' => 400],
    ],
    'digital' => [
        ['id' => 100, 'name' => 'D_Product 1', 'url' => 'https://google.com'],
        ['id' => 200, 'name' => 'D_Product 2', 'url' => 'https://google.com'],
    ],
    'xml' => [
        ['index' => 'X1', 'name' => 'X_Product 1', 'date' => '2025-11-01'],
        ['index' => 'X2', 'name' => 'X_Product 2', 'date' => '2025-10-31'],
    ]
];

echo '--- START ---' . PHP_EOL;

foreach ($products as $type => $data) {
    echo '--- Type ---' . strtoupper($type) . PHP_EOL;

    try {
        $output = $exporter->exportData($type, $data);
        echo '--- Output ---' . PHP_EOL;
        echo $output . PHP_EOL;
    } catch (\InvalidArgumentException $e) {
        echo '--- ERROR ---' . PHP_EOL;
        echo $e->getMessage() . PHP_EOL;
    }
}
