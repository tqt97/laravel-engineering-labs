<?php
namespace App\Notifications\Contracts;
use App\Notifications\Data\MultiChannelSendResult;
use App\Notifications\Data\NotificationMessage;
interface DeliveryStrategy
{
    /** @param list<NotificationChannel> $channels */
    public function deliver(array $channels, NotificationMessage $message): MultiChannelSendResult;
}
