<?php
namespace App\Notifications;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Data\SendResult;
final class NotificationService
{
    public function send(NotificationChannel $channel, NotificationMessage $message): SendResult
    {
        return $channel->send($message);
    }
}
