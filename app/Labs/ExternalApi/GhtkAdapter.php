<?php

declare(strict_types=1);

namespace App\Labs\ExternalApi;

final class GhtkAdapter implements ShippingProvider { public function create(string $orderId): ProviderResult { return new ProviderResult(true,'ghtk-'.$orderId); } }
