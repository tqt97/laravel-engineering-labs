<?php

namespace Tests\Feature\Notifications;

use App\Notifications\NotificationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class SlackNotificationTest extends TestCase
{
    public function test_it_sends_a_notification_to_slack(): void
    {
        config()->set('services.slack.webhook', 'https://hooks.slack.test/example');

        Http::fake([
            'https://hooks.slack.test/*' => Http::response('ok', 200),
        ]);

        $response = app(NotificationService::class)->send('Production deployment failed');

        $response->throw();

        Http::assertSent(fn ($request) =>
            $request->url() === 'https://hooks.slack.test/example'
            && $request['text'] === 'Production deployment failed'
        );
    }
}
