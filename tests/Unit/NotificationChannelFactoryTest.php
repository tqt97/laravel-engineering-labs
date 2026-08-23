<?php
namespace Tests\Unit;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Enums\ChannelType;
use App\Notifications\NotificationChannelFactory;
use PHPUnit\Framework\TestCase;
final class NotificationChannelFactoryTest extends TestCase
{
    public function test_it_resolves_channel_strategies(): void
    {
        $factory = new NotificationChannelFactory();
        self::assertInstanceOf(SlackChannel::class, $factory->make(ChannelType::SLACK));
        self::assertInstanceOf(ChatworkChannel::class, $factory->make(ChannelType::CHATWORK));
    }
}
