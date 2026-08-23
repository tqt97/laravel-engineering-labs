<?php
declare(strict_types=1);
namespace App\Labs\ModularMonolith\Orders\Domain;
final class Order { public function __construct(public string $id, public int $totalMinor, public bool $paymentAuthorized=false) {} public function markPaymentAuthorized(): void {$this->paymentAuthorized=true;} }
