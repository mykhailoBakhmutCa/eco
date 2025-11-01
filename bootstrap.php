<?php
declare(strict_types=1);

require 'vendor/autoload.php';

use App\Adapter\ThirdPartyXmlGenerator;
use App\Adapter\XmlExportAdapter;

use App\Strategy\CsvExportStrategy;
use App\Strategy\JsonExportStrategy;
use App\Strategy\DigitalExportStrategy;

use App\Strategy\StrategyRegistry;

use App\Services\ExportService;

$csvExportStrategy = new CsvExportStrategy();
$jsonExportStrategy = new JsonExportStrategy();
$digitalExportStrategy = new DigitalExportStrategy();

$thirdPartyXmlGenerator = new ThirdPartyXmlGenerator();
$xmlExportAdapter = new XmlExportAdapter($thirdPartyXmlGenerator);

$strategyMap = [
    'csv' => $csvExportStrategy,
    'json' => $jsonExportStrategy,
    'digital' => $digitalExportStrategy,
    'xml' => $xmlExportAdapter,
];

$registry = new StrategyRegistry($strategyMap);

$exportService = new ExportService($registry);

return $exportService;
