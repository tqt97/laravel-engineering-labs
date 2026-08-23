<?php

namespace App\Labs\FailureLab;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

final class IdempotencyLab
{
    public function __construct(private readonly ConnectionInterface $db) {}

    public function execute(string $key): array
    {
        try {
            $receipt = $this->db->table('lab_idempotency_receipts')->where('idempotency_key', $key)->first();
            if ($receipt) {
                return $this->replay($receipt);
            }

            $responseId = (string) Str::uuid();
            $this->db->table('lab_idempotency_receipts')->insert([
                'idempotency_key' => $key,
                'response_id' => $responseId,
                'side_effect_count' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'outcome' => 'executed',
                'response_id' => $responseId,
                'side_effect_count' => 1,
                'evidence' => [(new Evidence('unique-insert', 'success', 'Request đầu tiên tạo side effect.', ['key' => $key]))->toArray()],
            ];
        } catch (QueryException $exception) {
            $receipt = $this->db->table('lab_idempotency_receipts')->where('idempotency_key', $key)->first();
            if (! $receipt) {
                throw $exception;
            }

            return $this->replay($receipt, 'Một request đồng thời đã thắng UNIQUE constraint; response hiện tại được replay.');
        }
    }

    public function reset(): void
    {
        $this->db->table('lab_idempotency_receipts')->delete();
    }

    private function replay(object $receipt, string $message = 'Idempotency key đã tồn tại; không chạy side effect lần hai.'): array
    {
        return [
            'outcome' => 'replayed',
            'response_id' => $receipt->response_id,
            'side_effect_count' => (int) $receipt->side_effect_count,
            'evidence' => [(new Evidence('deduplicate', 'replayed', $message, ['key' => $receipt->idempotency_key]))->toArray()],
        ];
    }
}
