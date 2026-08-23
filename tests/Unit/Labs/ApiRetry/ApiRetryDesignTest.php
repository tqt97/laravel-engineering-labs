<?php

namespace Tests\Unit\Labs\ApiRetry;

use App\Labs\ApiRetry\ApiRetryDesign;
use PHPUnit\Framework\TestCase;

final class ApiRetryDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ApiRetryDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('client-decorator', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
