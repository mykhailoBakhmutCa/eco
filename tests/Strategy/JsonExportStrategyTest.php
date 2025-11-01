<?php
declare(strict_types=1);

namespace App\Tests\Strategy;

use App\Strategy\JsonExportStrategy;
use PHPUnit\Framework\TestCase;

class JsonExportStrategyTest extends TestCase
{
    public function testExportSuccess(): void
    {
        $strategy = new JsonExportStrategy();
        $data = ['id' => 1, 'name' => 'Тест'];

        $expectedJson = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $this->assertEquals($expectedJson, $strategy->export($data));
    }
}
