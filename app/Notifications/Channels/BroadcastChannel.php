<?php
namespace App\Notifications\Channels;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Data\SendResult;
final readonly class BroadcastChannel implements NotificationChannel
{
    /** @param list<NotificationChannel> $channels */
    public function __construct(private array $channels) {}
    public function send(NotificationMessage $message): SendResult
    {
        $successful = true;
        foreach ($this->channels as $channel) {
            $successful = $channel->send($message)->successful && $successful;
        }
        return new SendResult($successful);
    }
}
