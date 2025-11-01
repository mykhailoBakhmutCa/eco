<?php
declare(strict_types=1);

namespace App\Strategy;

use \InvalidArgumentException;

class StrategyRegistry
{
    private array $strategies;

    public function __construct(array $strategies)
    {
        $this->strategies = $strategies;
    }

    public function getStrategy(string $type): ExportStrategy
    {
        if (!isset($this->strategies[$type])) {
            throw new InvalidArgumentException('Strategy not found: ' . $type);
        }

        return $this->strategies[$type];
    }
}