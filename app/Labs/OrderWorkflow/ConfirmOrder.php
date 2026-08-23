<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
final readonly class ConfirmOrder { public function __construct(public string $orderId) {} }
