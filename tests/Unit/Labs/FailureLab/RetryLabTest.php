<?php

namespace Tests\Unit\Labs\FailureLab;

use App\Labs\FailureLab\ProviderScenario;
use App\Labs\FailureLab\RetryLab;
use App\Labs\FailureLab\SimulatedProvider;
use PHPUnit\Framework\TestCase;

final class RetryLabTest extends TestCase
{
    public function test_transient_429_is_retried_until_success(): void
    {
        $result = (new RetryLab(new SimulatedProvider()))->run(ProviderScenario::RateLimitedThenSuccess);

        self::assertSame('success', $result['outcome']);
        self::assertSame(3, $result['attempts']);
    }

    public function test_422_fails_fast(): void
    {
        $result = (new RetryLab(new SimulatedProvider()))->run(ProviderScenario::PermanentFailure);

        self::assertSame('failed_fast', $result['outcome']);
        self::assertSame(1, $result['attempts']);
    }
}
