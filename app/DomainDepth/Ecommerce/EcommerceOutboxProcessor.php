<?php
namespace App\DomainDepth\Ecommerce;
use Illuminate\Support\Facades\DB;
final class EcommerceOutboxProcessor
{
    public function __construct(private readonly FakeFulfillmentProvider $provider) {}
    /** @return array<string,mixed> */
    public function process(int $outboxId, string $failure = 'none'): array
    {
        $event = DB::table('dd_exec_ecommerce_outbox')->where('id', $outboxId)->first();
        if (! $event) { return ['status' => 'missing']; }
        $projection = DB::table('dd_exec_ecommerce_order_projection')->where('aggregate_key', $event->aggregate_key)->first();
        $currentVersion = (int) ($projection->last_version ?? 0);
        if ($projection && $projection->last_event_id === $event->event_id) {
            return ['status' => 'duplicate', 'projection_version' => $currentVersion];
        }
        $expected = $currentVersion + 1;
        $incomingVersion = (int) $event->aggregate_version;
        if ($failure === 'projection_gap') { $incomingVersion++; }
        if ($incomingVersion !== $expected) {
            return ['status' => 'gap', 'expected_version' => $expected, 'incoming_version' => $incomingVersion];
        }
        DB::transaction(function () use ($event, $incomingVersion): void {
            DB::table('dd_exec_ecommerce_order_projection')->updateOrInsert(
                ['aggregate_key' => $event->aggregate_key],
                ['last_version' => $incomingVersion, 'last_event_id' => $event->event_id, 'status' => 'projected',
                 'view_state' => json_encode(['event_type' => $event->event_type, 'version' => $incomingVersion]),
                 'created_at' => now(), 'updated_at' => now()]
            );
            DB::table('dd_exec_ecommerce_outbox')->where('id', $event->id)->update(['status' => 'published', 'published_at' => now(), 'updated_at' => now()]);
        });
        $idempotencyKey = $event->aggregate_key.':fulfillment';
        $attempt = DB::table('dd_exec_ecommerce_fulfillment_attempts')->where('idempotency_key', $idempotencyKey)->first();
        if ($attempt && $attempt->status === 'confirmed') {
            return ['status' => 'projected', 'provider_status' => 'deduped', 'provider_reference' => $attempt->provider_reference];
        }
        $result = $this->provider->send($idempotencyKey, $failure === 'provider_timeout');
        $attemptCount = (int) ($attempt->attempt_count ?? 0) + 1;
        DB::table('dd_exec_ecommerce_fulfillment_attempts')->updateOrInsert(
            ['idempotency_key' => $idempotencyKey],
            ['correlation_id' => $event->correlation_id, 'aggregate_key' => $event->aggregate_key,
             'status' => $result['status'], 'provider_reference' => $result['reference'],
             'attempt_count' => $attemptCount, 'last_error' => $result['error'],
             'created_at' => $attempt?->created_at ?? now(), 'updated_at' => now()]
        );
        return ['status' => 'projected', 'provider_status' => $result['status'], 'provider_reference' => $result['reference']];
    }
    /** @return array<string,mixed> */
    public function reconcile(string $aggregateKey): array
    {
        $key = $aggregateKey.':fulfillment';
        $attempt = DB::table('dd_exec_ecommerce_fulfillment_attempts')->where('idempotency_key', $key)->first();
        if (! $attempt || $attempt->status !== 'unknown') { return ['status' => $attempt->status ?? 'missing']; }
        $truth = $this->provider->reconcile($key);
        DB::table('dd_exec_ecommerce_fulfillment_attempts')->where('idempotency_key', $key)->update([
            'status' => $truth['status'], 'provider_reference' => $truth['reference'], 'reconciled_at' => now(), 'updated_at' => now(),
        ]);
        return $truth;
    }
}
