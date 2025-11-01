<?php
declare(strict_types=1);

namespace App\Strategy;

use \RuntimeException;

class JsonExportStrategy implements ExportStrategy
{
    public function export(array $data): string
    {
        try {
            $json = json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            throw new RuntimeException(
                "JSON encountered an error while dumping data: " . $e->getMessage(), 0, $e
            );
        }

        return $json;
    }
}