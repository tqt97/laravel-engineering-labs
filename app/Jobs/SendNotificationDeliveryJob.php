<?php
namespace App\Jobs;
use App\Models\NotificationDelivery;
use App\Notifications\Data\NotificationMessage;
use App\Notifications\Enums\DeliveryStatus;
use App\Notifications\NotificationChannelFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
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
            Log::info('notification.delivery.started', $this->context($delivery));
            if ($delivery->status === DeliveryStatus::SENT) { Log::info('notification.delivery.skipped_already_sent', $this->context($delivery)); return; }
            $delivery->update(['status' => DeliveryStatus::PROCESSING, 'attempts' => $delivery->attempts + 1]);
            $startedAt = hrtime(true);
            try {
                $result = $factory->make($delivery->channel)->send(new NotificationMessage((string) data_get($delivery->notification->payload, 'body')));
                $delivery->update(['status' => DeliveryStatus::SENT, 'external_id' => $result->externalId, 'sent_at' => now(), 'last_error' => null]);
                Log::info('notification.delivery.sent', $this->context($delivery) + ['duration_ms' => (hrtime(true) - $startedAt) / 1_000_000]);
            } catch (Throwable $e) {
                $delivery->update(['status' => DeliveryStatus::RETRYING, 'last_error' => $e->getMessage()]);
                Log::warning('notification.delivery.attempt_failed', $this->context($delivery) + ['error_class' => $e::class, 'error' => $e->getMessage()]);
                throw $e;
            }
        });
    }
    public function failed(?Throwable $exception): void
    {
        $delivery = NotificationDelivery::query()->find($this->deliveryId);
        $delivery?->update(['status' => DeliveryStatus::FAILED, 'last_error' => $exception?->getMessage()]);
        if ($delivery) Log::error('notification.delivery.failed', $this->context($delivery) + ['error' => $exception?->getMessage()]);
    }
    private function context(NotificationDelivery $delivery): array
    {
        return ['notification_id' => $delivery->notification_id, 'delivery_id' => $delivery->id, 'channel' => $delivery->channel->value, 'attempt' => $delivery->attempts, 'idempotency_key' => $delivery->idempotency_key];
    }
}
