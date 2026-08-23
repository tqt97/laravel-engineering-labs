<?php

declare(strict_types=1);

namespace App\Labs\ModularMonolith;

final class PaymentAdapter { public function __construct(public readonly array $context=[]) {} public function handle(array $input=[]): array { return $input + $this->context; } }
