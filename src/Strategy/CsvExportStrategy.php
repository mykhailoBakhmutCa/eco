<?php
declare(strict_types=1);

namespace App\Strategy;

class CsvExportStrategy implements ExportStrategy
{

    public function export(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $output = fopen('php://temp', 'r+');

        fputcsv($output, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($output, array_values($row));
        }

        rewind($output);

        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}