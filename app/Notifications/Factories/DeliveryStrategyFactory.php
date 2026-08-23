<?php
namespace App\Notifications\Factories;
use App\Notifications\Contracts\DeliveryStrategy;
use App\Notifications\Delivery\BroadcastDeliveryStrategy;
use App\Notifications\Delivery\FallbackDeliveryStrategy;
use App\Notifications\Delivery\FirstSuccessDeliveryStrategy;
use App\Notifications\Enums\DeliveryPolicy;
final class DeliveryStrategyFactory
{
    public function make(DeliveryPolicy $policy): DeliveryStrategy
    {
        return match ($policy) {
            DeliveryPolicy::ALL => new BroadcastDeliveryStrategy(),
            DeliveryPolicy::ANY => new FirstSuccessDeliveryStrategy(),
            DeliveryPolicy::FALLBACK => new FallbackDeliveryStrategy(),
        };
    }
}
