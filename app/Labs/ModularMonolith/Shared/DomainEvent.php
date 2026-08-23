<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith\Shared;
interface DomainEvent { public function name(): string; public function aggregateId(): string; }
