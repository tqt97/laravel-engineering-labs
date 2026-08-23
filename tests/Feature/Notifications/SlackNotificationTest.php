<?php
namespace Tests\Feature\Notifications;
use App\Notifications\Channels\SlackChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\NotificationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
final class SlackNotificationTest extends TestCase
{
    public function test_it_sends_through_the_slack_strategy(): void
    {
        config()->set('services.slack.webhook', 'https://hooks.slack.test/example');
        Http::fake(['https://hooks.slack.test/*' => Http::response('ok', 200)]);
        $result = app(NotificationService::class)->send(app(SlackChannel::class), new NotificationMessage('Production deployment failed'));
        $this->assertTrue($result->successful);
        Http::assertSentCount(1);
    }
}
