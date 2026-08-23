<?php
declare(strict_types=1);
namespace App\Labs\ImportPipeline;
final class JsonParser implements Parser { public function parse(string $content): iterable { $rows=json_decode($content,true,512,JSON_THROW_ON_ERROR); foreach($rows as $row) yield $row; } }
