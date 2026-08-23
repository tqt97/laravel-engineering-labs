<?php
namespace App\Labs\UserCsvImport;
final readonly class ImportResult { public function __construct(public int $row,public bool $ok,public ?string $error=null) {} }
interface RowStage { public function process(array $row): array; }
final class NormalizeEmailStage implements RowStage { public function process(array $row): array { $row['email']=strtolower(trim((string)($row['email']??''))); return $row; } }
final class RequireEmailStage implements RowStage { public function process(array $row): array { if(!filter_var($row['email']??'',FILTER_VALIDATE_EMAIL)) throw new \DomainException('invalid_email'); return $row; } }
final class UserImportPipeline { public function __construct(private array $stages) {} public function import(array $rows): array { $out=[]; foreach($rows as $i=>$row){try{foreach($this->stages as $s)$row=$s->process($row);$out[]=new ImportResult($i+1,true);}catch(\Throwable $e){$out[]=new ImportResult($i+1,false,$e->getMessage());}} return $out; } }
