<?php

declare(strict_types=1);

namespace App\Labs\Pricing;

final readonly class Cart { public function __construct(public int $subtotalMinor, public bool $vip=false) {} }
