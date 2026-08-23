<?php
namespace App\Labs\BulkAction;
final class BulkResult { private array $items=[]; public function record(string $id,bool $ok,?string $error=null): void { $this->items[$id]=['ok'=>$ok,'error'=>$error]; } public function summary(): array { $success=count(array_filter($this->items,fn($i)=>$i['ok'])); return ['total'=>count($this->items),'success'=>$success,'failed'=>count($this->items)-$success]; } }
