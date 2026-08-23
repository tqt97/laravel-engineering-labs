<?php
namespace Tests\Feature\Notifications;
use App\Models\Notification;
use App\Models\NotificationDelivery;
use App\Notifications\Enums\ChannelType;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\Enums\NotificationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
final class NotificationDeliveryStateTest extends TestCase
{
    use RefreshDatabase;
    public function test_notification_and_each_channel_delivery_have_independent_state(): void
    {
        $notification = Notification::query()->create(['event_type' => 'deployment_failed', 'payload' => ['body' => 'failed'], 'status' => NotificationStatus::PROCESSING]);
        $slack = $notification->deliveries()->create(['channel' => ChannelType::SLACK, 'status' => DeliveryStatus::SENT, 'attempts' => 1]);
        $chatwork = $notification->deliveries()->create(['channel' => ChannelType::CHATWORK, 'status' => DeliveryStatus::FAILED, 'attempts' => 3]);
        $this->assertSame(NotificationStatus::PROCESSING, $notification->status);
        $this->assertSame(DeliveryStatus::SENT, $slack->status);
        $this->assertSame(DeliveryStatus::FAILED, $chatwork->status);
    }
}
