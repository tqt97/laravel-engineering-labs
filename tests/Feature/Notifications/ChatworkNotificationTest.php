<?php
namespace Tests\Feature\Notifications;
use App\Notifications\NotificationService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
final class ChatworkNotificationTest extends TestCase
{
    public function test_it_sends_a_notification_to_chatwork(): void
    {
        config()->set('services.chatwork.token', 'secret');
        config()->set('services.chatwork.room_id', '42');
        config()->set('services.chatwork.base_url', 'https://api.chatwork.test/v2');
        Http::fake(['https://api.chatwork.test/*' => Http::response(['message_id' => 'm-1'], 200)]);
        app(NotificationService::class)->send('chatwork', 'Database latency is high')->throw();
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/rooms/42/messages') && $request['body'] === 'Database latency is high');
    }
}
