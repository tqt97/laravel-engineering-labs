<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
final class CsvImporter extends AbstractImporter { protected function normalize(array $row): array { return array_map(static fn($v)=>is_string($v)?trim($v):$v,$row); } }
