<?php
namespace App\Jobs;
use App\Models\NotificationDelivery;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;
final class SendNotificationDeliveryJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 15;
    public function __construct(public readonly int $deliveryId) {}
    public function backoff(): array { return [5, 30, 120]; }
    public function handle(NotificationChannelFactory $factory): void
    {
        $delivery = NotificationDelivery::query()->with('notification')->findOrFail($this->deliveryId);
        $delivery->update(['status' => DeliveryStatus::PROCESSING, 'attempts' => $delivery->attempts + 1]);
        $result = $factory->make($delivery->channel)->send(new NotificationMessage((string) data_get($delivery->notification->payload, 'body')));
        $delivery->update(['status' => DeliveryStatus::SENT, 'external_id' => $result->externalId, 'sent_at' => now(), 'last_error' => null]);
    }
    public function failed(?Throwable $exception): void
    {
        NotificationDelivery::query()->whereKey($this->deliveryId)->update(['status' => DeliveryStatus::FAILED, 'last_error' => $exception?->getMessage()]);
    }
}
