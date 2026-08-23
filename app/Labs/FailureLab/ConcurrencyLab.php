<?php

namespace App\Labs\FailureLab;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\Query\Expression;

final class ConcurrencyLab
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function reserve(string $mode, int $delayMs = 120): array
    {
        return $mode === 'atomic' ? $this->atomicReserve() : $this->naiveReserve($delayMs);
    }

    public function reset(int $stock = 1): array
    {
        $this->db->table('lab_stock_items')->updateOrInsert(
            ['sku' => 'DEMO-001'],
            ['available' => $stock, 'version' => 0, 'updated_at' => now(), 'created_at' => now()],
        );

        return $this->snapshot();
    }

    public function snapshot(): array
    {
        $row = $this->db->table('lab_stock_items')->where('sku', 'DEMO-001')->first();

        return [
            'available' => (int) ($row->available ?? 0),
            'version' => (int) ($row->version ?? 0),
        ];
    }

    private function naiveReserve(int $delayMs): array
    {
        $before = $this->snapshot();
        if ($before['available'] <= 0) {
            return $this->soldOut($before, 'naive-check');
        }

        usleep(max(0, $delayMs) * 1000);
        $this->db->table('lab_stock_items')->where('sku', 'DEMO-001')->update([
            'available' => $before['available'] - 1,
            'version' => $before['version'] + 1,
            'updated_at' => now(),
        ]);

        return [
            'outcome' => 'reserved',
            'mode' => 'naive',
            'before' => $before,
            'after' => $this->snapshot(),
            'evidence' => [(new Evidence('read-then-write', 'warning', 'Read → delay → write tạo race window. Hãy chạy nhiều request song song.', ['delay_ms' => $delayMs]))->toArray()],
        ];
    }

    private function atomicReserve(): array
    {
        $affected = $this->db->table('lab_stock_items')
            ->where('sku', 'DEMO-001')
            ->where('available', '>', 0)
            ->update([
                'available' => new Expression('available - 1'),
                'version' => new Expression('version + 1'),
                'updated_at' => now(),
            ]);

        $after = $this->snapshot();
        if ($affected === 0) {
            return $this->soldOut($after, 'atomic-update');
        }

        return [
            'outcome' => 'reserved',
            'mode' => 'atomic',
            'after' => $after,
            'evidence' => [(new Evidence('conditional-update', 'success', 'UPDATE ... WHERE available > 0 biến check + mutation thành một DB statement.', ['affected_rows' => $affected]))->toArray()],
        ];
    }

    private function soldOut(array $snapshot, string $step): array
    {
        return [
            'outcome' => 'sold_out',
            'after' => $snapshot,
            'evidence' => [(new Evidence($step, 'blocked', 'Không còn stock; invariant không cho reserve.', $snapshot))->toArray()],
        ];
    }
}
