<?php
namespace App\Notifications;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Enums\ChannelType;
use Illuminate\Contracts\Container\Container;
final readonly class NotificationChannelFactory
{
    public function __construct(private Container $container) {}
    public function make(ChannelType $type): NotificationChannel
    {
        return match ($type) {
            ChannelType::SLACK => $this->container->make(SlackChannel::class),
            ChannelType::CHATWORK => $this->container->make(ChatworkChannel::class),
        };
    }
}
