<?php
declare(strict_types=1);

namespace App\Strategy;

class DigitalExportStrategy implements ExportStrategy
{

    public function export(array $data): string
    {
        $output = "Digital products" . PHP_EOL;

        foreach ($data as $item) {
            $output .= sprintf("Id: %s | URL: %s" . PHP_EOL,
                $item['id'] ?? 'N/A',
                        $item['url'] ?? 'N/A'
            );
        }

        return $output;
    }
}