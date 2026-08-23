<?php
namespace Tests\Feature\Notifications;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\ChannelType;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
final class MultiChannelNotificationTest extends TestCase
{
    public function test_it_treats_multiple_channels_as_one_broadcast_destination(): void
    {
        config()->set('services.slack.webhook', 'https://hooks.slack.test/example');
        config()->set('services.chatwork.token', 'secret'); config()->set('services.chatwork.room_id', '42'); config()->set('services.chatwork.base_url', 'https://api.chatwork.test/v2');
        Http::fake([
            'https://hooks.slack.test/*' => Http::response('ok', 200),
            'https://api.chatwork.test/*' => Http::response(['message_id' => 'm-1'], 200),
        ]);
        $channel = app(NotificationChannelFactory::class)->makeMany([ChannelType::SLACK, ChannelType::CHATWORK]);
        $result = $channel->send(new NotificationMessage('Critical alert'));
        $this->assertTrue($result->successful); Http::assertSentCount(2);
    }
}
