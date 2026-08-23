<?php
namespace App\Labs\LargeExport;
final class RecordStream { public function rows(iterable $records): \Generator { foreach($records as $record) yield $record; } public function chunks(iterable $records,int $size): \Generator { $chunk=[]; foreach($this->rows($records) as $r){$chunk[]=$r;if(count($chunk)===$size){yield $chunk;$chunk=[];}} if($chunk) yield $chunk; } }
final class ExportManifest { private array $parts=[]; public function addPart(int $index,int $count): void { if(isset($this->parts[$index])) throw new \DomainException('duplicate_part'); $this->parts[$index]=$count; } public function totalRows(): int { return array_sum($this->parts); } }
