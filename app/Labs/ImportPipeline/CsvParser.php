<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
final class CsvParser implements Parser { public function parse(string $content): iterable { foreach(preg_split('/\R/',trim($content)) ?: [] as $line){ $row=str_getcsv($line); if($row!==[null] && $row!==[]) yield $row; } } }
