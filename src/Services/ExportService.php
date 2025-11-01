<?php
declare(strict_types=1);

namespace App\Services;

use App\Strategy\StrategyRegistry;

class ExportService
{
    private StrategyRegistry $strategyRegistry;

    public function __construct(StrategyRegistry $strategyRegistry)
    {
        $this->strategyRegistry = $strategyRegistry;
    }

    public function exportData(string $type, array $data): string
    {
        $strategy = $this->strategyRegistry->getStrategy($type);

        echo "--- Exporting $type using strategy" . get_class($strategy) . "---\n";

        return $strategy->export($data);
    }
}