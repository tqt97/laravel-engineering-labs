<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final readonly class Money { public function __construct(public int $minor) { if($minor < 0) throw new \InvalidArgumentException('Money cannot be negative'); } public function minus(int $discount): self { return new self(max(0,$this->minor-$discount)); } }
