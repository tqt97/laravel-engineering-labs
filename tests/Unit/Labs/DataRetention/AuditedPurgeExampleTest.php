<?php

namespace Tests\Unit\Labs\DataRetention;

use App\Labs\DataRetention\AuditedPurgeExample;
use PHPUnit\Framework\TestCase;

final class AuditedPurgeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new AuditedPurgeExample())->purge(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Audited purge', $result['phase']);
    }
}
