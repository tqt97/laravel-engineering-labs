<?php

namespace Tests\Unit\Labs\SoftDeleteLifecycle;

use App\Labs\SoftDeleteLifecycle\RetentionPurgeExample;
use PHPUnit\Framework\TestCase;

final class RetentionPurgeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RetentionPurgeExample())->transition(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Retention purge', $result['phase']);
    }
}
