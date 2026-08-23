<?php
namespace App\Notifications\Channels;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Data\SendResult;
use Illuminate\Support\Facades\Http;
final class SlackChannel implements NotificationChannel
{
    public function send(NotificationMessage $message): SendResult
    {
        Http::post((string) config('services.slack.webhook'), ['text' => $message->body])->throw();
        return SendResult::success();
    }
}
