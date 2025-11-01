<?php
declare(strict_types=1);

namespace App\Tests\Services;

use App\Services\ExportService;
use App\Strategy\ExportStrategy;
use App\Strategy\StrategyRegistry;
use PHPUnit\Framework\TestCase;

class ExportServiceTest extends TestCase
{
    public function testExportDataDelegatesCorrectly(): void
    {
        $testType = 'digital';
        $testData = ['id' => 1];
        $expectedResult = 'Expected result';

        $strategyMock = $this->createMock(ExportStrategy::class);

        $strategyMock->expects($this->once())
            ->method('export')
            ->with($testData)
            ->willReturn($expectedResult);

        $registryMock = $this->createMock(StrategyRegistry::class);

        $registryMock->expects($this->once())
            ->method('getStrategy')
            ->with($testType)
            ->willReturn($strategyMock);

        $service = new ExportService($registryMock);

        $result = $service->exportData($testType, $testData);

        $this->assertEquals($expectedResult, $result);
    }
}
