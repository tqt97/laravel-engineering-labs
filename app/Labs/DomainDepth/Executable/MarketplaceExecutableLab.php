<?php
namespace App\Labs\DomainDepth\Executable;
use App\DomainDepth\Marketplace\MarketplaceOutboxProcessor;
use App\Labs\Contracts\ExecutableLab;
use App\Labs\Support\LabEvidence;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
final class MarketplaceExecutableLab implements ExecutableLab
{
    public function __construct(private readonly MarketplaceOutboxProcessor $processor) {}
    public function key(): string { return 'domain-depth-marketplace-executable'; }
    public function title(): string { return 'Marketplace Cross-Capability System'; }
    public function category(): string { return 'Domain · Marketplace'; }
    public function summary(): string { return 'Cross-capability lab với transaction, outbox, projection, fake provider và reconciliation.'; }
    public function problem(): string { return 'Capability riêng lẻ có thể đúng nhưng toàn journey vẫn sai khi commit, queue, projection và external side effect lệch nhau.'; }
    public function invariant(): string { return 'Gross = seller payable + commission; settlement và payout dùng business identity bất biến; retry không double-credit seller hoặc double-pay.'; }
    public function controls(): array { return [[
        'name' => 'failure', 'label' => 'Failure injection', 'type' => 'select', 'options' => [
            'none' => 'Happy path', 'timeout_after_commit' => 'Timeout sau DB commit',
            'duplicate_event' => 'Deliver outbox hai lần', 'provider_timeout' => 'Provider timeout / unknown outcome',
            'projection_gap' => 'Projection version gap',
        ],
    ]]; }
    public function run(array $input): array
    {
        foreach (['dd_exec_marketplace_orders','dd_exec_marketplace_outbox','dd_exec_marketplace_seller_projection','dd_exec_marketplace_payout_attempts'] as $table) {
            if (! Schema::hasTable($table)) {
                return LabEvidence::result('setup_required', [], [LabEvidence::row('database', 'error', 'Chạy php artisan migrate:fresh --seed trước khi chạy lab.', ['missing_table' => $table])]);
            }
        }
        $failure = (string) ($input['failure'] ?? 'none');
        $correlationId = (string) Str::uuid();
        $businessKey = 'marketplace-demo-'.$failure;
        $commandKey = $businessKey.':settle-order';
        $created = false;
        $outboxId = null;
        DB::transaction(function () use ($correlationId, $businessKey, $commandKey, &$created, &$outboxId): void {
            $existing = DB::table('dd_exec_marketplace_orders')->where('command_key', $commandKey)->first();
            if ($existing) {
                $outboxId = DB::table('dd_exec_marketplace_outbox')->where('aggregate_key', $businessKey)->value('id');
                return;
            }
            DB::table('dd_exec_marketplace_orders')->insert([
                'correlation_id' => $correlationId, 'business_key' => $businessKey, 'command_key' => $commandKey,
                'status' => 'accepted', 'amount_minor' => 125000, 'version' => 1,
                'snapshot' => json_encode(['stages' => ['Capture marketplace order', 'Calculate commission', 'Credit seller payable', 'Dispatch payout'], 'currency' => 'VND']),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $eventId = $businessKey.':v1';
            $outboxId = DB::table('dd_exec_marketplace_outbox')->insertGetId([
                'correlation_id' => $correlationId, 'event_id' => $eventId, 'aggregate_key' => $businessKey,
                'aggregate_version' => 1, 'event_type' => 'Marketplace.Accepted',
                'payload' => json_encode(['business_key' => $businessKey, 'amount_minor' => 125000]),
                'status' => 'pending', 'created_at' => now(), 'updated_at' => now(),
            ]);
            $created = true;
        });
        $evidence = [LabEvidence::row('transaction', $created ? 'success' : 'info', $created ? 'Aggregate + Outbox commit cùng transaction.' : 'Retry command đọc canonical state; không tạo aggregate thứ hai.', ['correlation_id' => $correlationId, 'business_key' => $businessKey])];
        if ($failure === 'timeout_after_commit') {
            $canonicalCount = DB::table('dd_exec_marketplace_orders')->where('command_key', $commandKey)->count();
            $evidence[] = LabEvidence::row('http-timeout', $canonicalCount === 1 ? 'success' : 'warning', 'DB đã commit nhưng response bị timeout. Retry lookup theo command_key chỉ thấy một canonical aggregate.', ['command_key' => $commandKey, 'canonical_count' => $canonicalCount]);
        }
        $result = $this->processor->process((int) $outboxId, $failure);
        $evidence[] = LabEvidence::row('outbox-consumer', in_array($result['status'] ?? '', ['gap','missing'], true) ? 'warning' : 'success', 'Outbox consumer xử lý projection và external boundary.', $result);
        if ($failure === 'duplicate_event') {
            $duplicate = $this->processor->process((int) $outboxId, 'none');
            $evidence[] = LabEvidence::row('duplicate-delivery', ($duplicate['status'] ?? '') === 'duplicate' ? 'success' : 'warning', 'Deliver lại cùng event_id; projection phải dedupe.', $duplicate);
        }
        if ($failure === 'provider_timeout') {
            $reconciled = $this->processor->reconcile($businessKey);
            $evidence[] = LabEvidence::row('reconciliation', ($reconciled['status'] ?? '') === 'confirmed' ? 'success' : 'warning', 'Không retry side effect mù quáng; query fake provider để reconcile unknown outcome.', $reconciled);
        }
        $state = [
            'aggregate' => DB::table('dd_exec_marketplace_orders')->where('business_key', $businessKey)->first(),
            'outbox' => DB::table('dd_exec_marketplace_outbox')->where('aggregate_key', $businessKey)->get()->all(),
            'projection' => DB::table('dd_exec_marketplace_seller_projection')->where('aggregate_key', $businessKey)->first(),
            'external_attempt' => DB::table('dd_exec_marketplace_payout_attempts')->where('aggregate_key', $businessKey)->first(),
        ];
        return LabEvidence::result(($result['status'] ?? '') === 'gap' ? 'observed_failure' : 'safe', [
            'aggregate_count' => DB::table('dd_exec_marketplace_orders')->where('business_key', $businessKey)->count(),
            'outbox_count' => DB::table('dd_exec_marketplace_outbox')->where('aggregate_key', $businessKey)->count(),
            'projection_version' => (int) (DB::table('dd_exec_marketplace_seller_projection')->where('aggregate_key', $businessKey)->value('last_version') ?? 0),
        ], $evidence, $state);
    }
    public function reset(): array
    {
        if (Schema::hasTable('dd_exec_marketplace_payout_attempts')) DB::table('dd_exec_marketplace_payout_attempts')->delete();
        if (Schema::hasTable('dd_exec_marketplace_seller_projection')) DB::table('dd_exec_marketplace_seller_projection')->delete();
        if (Schema::hasTable('dd_exec_marketplace_outbox')) DB::table('dd_exec_marketplace_outbox')->delete();
        if (Schema::hasTable('dd_exec_marketplace_orders')) DB::table('dd_exec_marketplace_orders')->delete();
        return LabEvidence::result('reset', [], [LabEvidence::row('reset', 'success', 'Đã xóa fixture state của executable domain lab.')]);
    }
}
