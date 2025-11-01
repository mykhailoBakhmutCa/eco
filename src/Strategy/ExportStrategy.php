<?php
declare(strict_types=1);

namespace App\Strategy;

interface ExportStrategy
{
    public function export(array $data): string;
}