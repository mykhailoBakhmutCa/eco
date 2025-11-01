<?php
declare(strict_types=1);

namespace App\Adapter;

use App\Strategy\ExportStrategy;

class XmlExportAdapter implements ExportStrategy
{
    private ThirdPartyXmlGenerator $thirdPartyXmlGenerator;

    public function __construct(ThirdPartyXmlGenerator $thirdPartyXmlGenerator)
    {
        $this->thirdPartyXmlGenerator = $thirdPartyXmlGenerator;
    }

    public function export(array $data): string
    {
        if (empty($data)) {
            return '<?xml version="1.0" encoding="UTF-8"><products>';
        }

        $keys = array_keys($data[0]);
        $values = [];

        foreach ($data as $row) {
            $values[] = array_values($row);
        }

        return $this->thirdPartyXmlGenerator->generateXmlString($keys, $values);
    }
}