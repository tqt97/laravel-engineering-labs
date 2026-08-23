<?php

namespace Tests\Unit\Labs\DataRetention;

use App\Labs\DataRetention\RetentionPolicyExample;
use PHPUnit\Framework\TestCase;

final class RetentionPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RetentionPolicyExample())->purge(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Retention policy', $result['phase']);
    }
}
