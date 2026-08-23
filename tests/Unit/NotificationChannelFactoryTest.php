<?php
namespace Tests\Unit;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Enums\ChannelType;
use App\Notifications\NotificationChannelFactory;
use Tests\TestCase;
final class NotificationChannelFactoryTest extends TestCase
{
    public function test_it_delegates_object_construction_to_the_laravel_container(): void
    {
        $factory = app(NotificationChannelFactory::class);
        $this->assertInstanceOf(SlackChannel::class, $factory->make(ChannelType::SLACK));
        $this->assertInstanceOf(ChatworkChannel::class, $factory->make(ChannelType::CHATWORK));
    }
}
