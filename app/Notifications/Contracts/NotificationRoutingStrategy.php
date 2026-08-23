<?php
namespace App\Notifications\Contracts;
use App\Notifications\Data\NotificationContext;
use App\Notifications\Enums\ChannelType;
interface NotificationRoutingStrategy
{
    /** @return list<ChannelType> */
    public function channelsFor(NotificationContext $context): array;
}
