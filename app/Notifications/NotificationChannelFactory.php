<?php
namespace App\Notifications;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Enums\ChannelType;
final readonly class NotificationChannelFactory
{
    public function __construct(private ChannelRegistry $registry) {}
    public function make(ChannelType $type): NotificationChannel { return $this->registry->get($type); }
}
