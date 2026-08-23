<?php
namespace App\Notifications\Data;
use App\Notifications\Enums\ChannelType;
final readonly class NotificationContext
{
    /** @param list<ChannelType> $preferredChannels */
    public function __construct(public string $eventType, public array $preferredChannels) {}
}
