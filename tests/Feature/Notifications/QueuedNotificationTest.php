<?php
namespace Tests\Feature\Notifications;
use App\Jobs\SendNotificationJob;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\ChannelType;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;
final class QueuedNotificationTest extends TestCase
{
    public function test_notification_delivery_can_be_dispatched_asynchronously(): void
    {
        Queue::fake();
        SendNotificationJob::dispatch(ChannelType::SLACK, new NotificationMessage('Queue me'));
        Queue::assertPushed(SendNotificationJob::class, fn ($job) => $job->channel === ChannelType::SLACK);
    }
}
