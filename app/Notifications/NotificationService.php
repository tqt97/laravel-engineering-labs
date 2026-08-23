<?php

namespace App\Notifications;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

final class NotificationService
{
    public function send(string $message): Response
    {
        return Http::post((string) config('services.slack.webhook'), [
            'text' => $message,
        ]);
    }
}
