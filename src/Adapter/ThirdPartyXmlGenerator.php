<?php
declare(strict_types=1);

namespace App\Adapter;

class ThirdPartyXmlGenerator
{
    public function generateXmlString(array $keys, array $values): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL . '<products>' . PHP_EOL;

        foreach ($values as $row) {
            $xml .= ' <product>' . PHP_EOL;
            foreach ($keys as $i => $key) {
                $xml .= '    <' . $key . '>' . htmlspecialchars((string)$row[$i]) . '</' . $key . '>' . PHP_EOL;
            }
            $xml .= '</product>' . PHP_EOL;
        }
        $xml .= '</products>';

        return $xml;
    }
}