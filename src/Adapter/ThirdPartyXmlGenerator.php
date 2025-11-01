<?php
declare(strict_types=1);

namespace App\Adapter;

class ThirdPartyXmlGenerator
{
    public function generateXmlString(array $keys, array $values): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><products>\n';

        foreach ($values as $row) {
            $xml .= ' <product>\n';
            foreach ($keys as $i => $key) {
                $xml .= '    <' . $key . '>' . htmlspecialchars((string)$row[$i]) . '</' . $key . '>\n';
            }
            $xml .= '</product>\n';
        }
        $xml .= '</products>';

        return $xml;
    }
}