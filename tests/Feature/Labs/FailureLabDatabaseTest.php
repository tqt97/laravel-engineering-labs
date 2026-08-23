<?php

namespace Tests\Feature\Labs;

use App\Labs\FailureLab\ConcurrencyLab;
use App\Labs\FailureLab\IdempotencyLab;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class FailureLabDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_atomic_reservation_allows_only_one_success(): void
    {
        $lab = app(ConcurrencyLab::class);
        $lab->reset(1);

        self::assertSame('reserved', $lab->reserve('atomic')['outcome']);
        self::assertSame('sold_out', $lab->reserve('atomic')['outcome']);
        self::assertSame(0, $lab->snapshot()['available']);
    }

    public function test_same_idempotency_key_replays_original_response(): void
    {
        $lab = app(IdempotencyLab::class);
        $lab->reset();

        $first = $lab->execute('payment:1001');
        $second = $lab->execute('payment:1001');

        self::assertSame('executed', $first['outcome']);
        self::assertSame('replayed', $second['outcome']);
        self::assertSame($first['response_id'], $second['response_id']);
        self::assertSame(1, $second['side_effect_count']);
    }
}
