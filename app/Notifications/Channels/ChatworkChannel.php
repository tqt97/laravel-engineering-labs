<?php
namespace App\Notifications\Channels;
use App\Notifications\Contracts\NotificationChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Data\SendResult;
use Illuminate\Support\Facades\Http;
final class ChatworkChannel implements NotificationChannel
{
    public function send(NotificationMessage $message): SendResult
    {
        $roomId = (string) config('services.chatwork.room_id');
        $response = Http::withToken((string) config('services.chatwork.token'))
            ->post(rtrim((string) config('services.chatwork.base_url'), '/')."/rooms/{$roomId}/messages", ['body' => $message->body])
            ->throw();
        return SendResult::success((string) $response->json('message_id'));
    }
}
