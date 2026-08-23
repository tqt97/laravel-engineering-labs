<?php
namespace App\Notifications\Delivery;
use App\Notifications\Contracts\DeliveryStrategy;
use App\Notifications\Data\MultiChannelSendResult;
use App\Notifications\Data\NotificationMessage;
final class BroadcastDeliveryStrategy implements DeliveryStrategy
{
    public function deliver(array $channels, NotificationMessage $message): MultiChannelSendResult
    { return new MultiChannelSendResult(array_map(fn ($channel) => $channel->send($message), $channels)); }
}
