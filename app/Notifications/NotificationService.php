<?php

namespace App\Notifications;

use InvalidArgumentException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

final class NotificationService
{
    public function send(string $channel, string $message): Response
    {
        if ($channel === 'slack') {
            return Http::post((string) config('services.slack.webhook'), [
                'text' => $message,
            ]);
        }

        if ($channel === 'chatwork') {
            $roomId = (string) config('services.chatwork.room_id');

            return Http::withToken((string) config('services.chatwork.token'))
                ->post(rtrim((string) config('services.chatwork.base_url'), '/')."/rooms/{$roomId}/messages", [
                    'body' => $message,
                ]);
        }

        throw new InvalidArgumentException("Unsupported notification channel [{$channel}].");
    }
}
