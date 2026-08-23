<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
interface ImportStep { public function process(array $row): array; }
