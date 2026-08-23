<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

interface ShippingProvider { public function create(string $orderId): ProviderResult; }

final readonly class ProviderResult { public function __construct(public bool $successful, public string $reference='', public ?string $errorCode=null) {} }
