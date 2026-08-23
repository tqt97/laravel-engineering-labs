<?php
namespace Tests\Unit;
use App\Notifications\Delivery\BroadcastDeliveryStrategy;
use App\Notifications\Delivery\FallbackDeliveryStrategy;
use App\Notifications\Delivery\FirstSuccessDeliveryStrategy;
use App\Notifications\Enums\DeliveryPolicy;
use App\Notifications\Factories\DeliveryStrategyFactory;
use PHPUnit\Framework\TestCase;
final class DeliveryStrategyFactoryTest extends TestCase
{
    public function test_each_delivery_policy_resolves_to_its_own_coordination_strategy(): void
    {
        $factory = new DeliveryStrategyFactory();
        self::assertInstanceOf(BroadcastDeliveryStrategy::class, $factory->make(DeliveryPolicy::ALL));
        self::assertInstanceOf(FirstSuccessDeliveryStrategy::class, $factory->make(DeliveryPolicy::ANY));
        self::assertInstanceOf(FallbackDeliveryStrategy::class, $factory->make(DeliveryPolicy::FALLBACK));
    }
}
