<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
final readonly class CancelOrder { public function __construct(public string $orderId, public string $reason) {} }
