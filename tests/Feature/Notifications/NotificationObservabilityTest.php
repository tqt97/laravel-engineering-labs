<?php
namespace Tests\Feature\Notifications;
use App\Jobs\SendNotificationDeliveryJob;
use App\Models\Notification;
use App\Notifications\Enums\ChannelType;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\Enums\NotificationStatus;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\TestCase;
final class NotificationObservabilityTest extends TestCase
{
    use RefreshDatabase;
    public function test_already_sent_delivery_emits_traceable_structured_log_context(): void
    {
        $notification = Notification::query()->create(['event_type' => 'deployment_failed', 'payload' => ['body' => 'failed'], 'status' => NotificationStatus::SUCCESS]);
        $delivery = $notification->deliveries()->create(['channel' => ChannelType::SLACK, 'status' => DeliveryStatus::SENT, 'attempts' => 1, 'idempotency_key' => '22222222-2222-4222-8222-222222222222']);
        Log::spy();
        (new SendNotificationDeliveryJob($delivery->id))->handle(app(NotificationChannelFactory::class));
        Log::shouldHaveReceived('info')->with('notification.delivery.skipped_already_sent', Mockery::on(fn (array $context) => $context['delivery_id'] === $delivery->id && $context['channel'] === 'slack'));
    }
}
