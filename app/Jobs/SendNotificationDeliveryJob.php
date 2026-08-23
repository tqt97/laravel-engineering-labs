<?php
namespace App\Jobs;
use App\Models\NotificationDelivery;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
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
        $delivery = NotificationDelivery::query()->findOrFail($this->deliveryId);
        Cache::lock('notification-delivery:'.$delivery->idempotency_key, 30)->block(5, function () use ($factory): void {
            $delivery = NotificationDelivery::query()->with('notification')->findOrFail($this->deliveryId);
            if ($delivery->status === DeliveryStatus::SENT) return;
            $delivery->update(['status' => DeliveryStatus::PROCESSING, 'attempts' => $delivery->attempts + 1]);
            try {
                $result = $factory->make($delivery->channel)->send(new NotificationMessage((string) data_get($delivery->notification->payload, 'body')));
                $delivery->update(['status' => DeliveryStatus::SENT, 'external_id' => $result->externalId, 'sent_at' => now(), 'last_error' => null]);
            } catch (Throwable $e) {
                $delivery->update(['status' => DeliveryStatus::RETRYING, 'last_error' => $e->getMessage()]);
                throw $e;
            }
        });
    }
    public function failed(?Throwable $exception): void { NotificationDelivery::query()->whereKey($this->deliveryId)->update(['status' => DeliveryStatus::FAILED, 'last_error' => $exception?->getMessage()]); }
}
