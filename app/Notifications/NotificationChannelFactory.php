<?php
namespace App\Notifications;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Enums\ChannelType;
final class NotificationChannelFactory
{
    public function make(ChannelType $type): NotificationChannel
    {
        return match ($type) {
            ChannelType::SLACK => new SlackChannel(),
            ChannelType::CHATWORK => new ChatworkChannel(),
        };
    }
}
