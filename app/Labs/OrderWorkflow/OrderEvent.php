<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
final readonly class OrderEvent { public function __construct(public string $orderId, public string $name, public array $metadata=[]) {} }
