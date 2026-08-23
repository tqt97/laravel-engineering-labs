<?php
namespace Tests\Feature\Notifications;
use App\Notifications\Channels\ChatworkChannel;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\NotificationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
final class ChatworkNotificationTest extends TestCase
{
    public function test_it_sends_through_the_chatwork_strategy(): void
    {
        config()->set('services.chatwork.token', 'secret'); config()->set('services.chatwork.room_id', '42'); config()->set('services.chatwork.base_url', 'https://api.chatwork.test/v2');
        Http::fake(['https://api.chatwork.test/*' => Http::response(['message_id' => 'm-1'], 200)]);
        $result = app(NotificationService::class)->send(app(ChatworkChannel::class), new NotificationMessage('Database latency is high'));
        $this->assertTrue($result->successful); $this->assertSame('m-1', $result->externalId);
    }
}
