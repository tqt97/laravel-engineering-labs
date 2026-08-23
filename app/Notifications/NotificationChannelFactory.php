<?php
namespace App\Notifications;
use App\Notifications\Channels\BroadcastChannel;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Enums\ChannelType;
final readonly class NotificationChannelFactory
{
    public function __construct(private ChannelRegistry $registry) {}
    public function make(ChannelType $type): NotificationChannel { return $this->registry->get($type); }
    /** @param list<ChannelType> $types */
    public function makeMany(array $types): NotificationChannel
    {
        return new BroadcastChannel(array_map(fn (ChannelType $type) => $this->make($type), $types));
    }
}
