<?php
declare(strict_types=1);

namespace App\Tests\Adapter;

use App\Adapter\ThirdPartyXmlGenerator;
use App\Adapter\XmlExportAdapter;
use PHPUnit\Framework\TestCase;

class XmlExportAdapterTest extends TestCase
{
    public function testAdapterConvertsDataCorrectly(): void
    {
        $thirdPartyXmlGenerator = new ThirdPartyXmlGenerator();

        $adapter = new XmlExportAdapter($thirdPartyXmlGenerator);

        $data = [
            ['id' => 101, 'name' => 'Product 1'],
            ['id' => 102, 'name' => 'Product 2'],
        ];

        $resultXml = $adapter->export($data);

        $this->assertStringContainsString('<products>', $resultXml);

        $this->assertStringContainsString('<product>', $resultXml);
        $this->assertStringContainsString('<id>101</id>', $resultXml);
        $this->assertStringContainsString('<name>Product 1</name>', $resultXml);

        $this->assertStringContainsString('<id>102</id>', $resultXml);
        $this->assertStringContainsString('<name>Product 2</name>', $resultXml);
    }
}
