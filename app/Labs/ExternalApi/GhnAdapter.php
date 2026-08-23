<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

final class GhnAdapter implements ShippingProvider { public function create(string $orderId): ProviderResult { return new ProviderResult(true,'ghn-'.$orderId); } }
