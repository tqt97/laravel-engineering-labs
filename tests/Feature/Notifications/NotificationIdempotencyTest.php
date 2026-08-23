<?php
namespace Tests\Feature\Notifications;
use App\Models\Notification;
use App\Notifications\Enums\ChannelType;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\Enums\NotificationStatus;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
final class NotificationIdempotencyTest extends TestCase
{
    use RefreshDatabase;
    public function test_delivery_idempotency_key_is_enforced_by_the_database(): void
    {
        $notification = Notification::query()->create(['event_type' => 'deployment_failed', 'payload' => ['body' => 'failed'], 'status' => NotificationStatus::PENDING]);
        $attributes = ['channel' => ChannelType::SLACK, 'status' => DeliveryStatus::PENDING, 'attempts' => 0, 'idempotency_key' => '11111111-1111-4111-8111-111111111111'];
        $notification->deliveries()->create($attributes);
        $this->expectException(QueryException::class);
        $notification->deliveries()->create($attributes);
    }
}
