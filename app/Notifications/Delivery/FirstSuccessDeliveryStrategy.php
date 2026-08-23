<?php
namespace App\Notifications\Delivery;
use App\Notifications\Contracts\DeliveryStrategy;
use App\Notifications\Data\MultiChannelSendResult;
use App\Notifications\Data\NotificationMessage;
class FirstSuccessDeliveryStrategy implements DeliveryStrategy
{
    public function deliver(array $channels, NotificationMessage $message): MultiChannelSendResult
    {
        $results = [];
        foreach ($channels as $channel) { $result = $channel->send($message); $results[] = $result; if ($result->successful) break; }
        return new MultiChannelSendResult($results);
    }
}
