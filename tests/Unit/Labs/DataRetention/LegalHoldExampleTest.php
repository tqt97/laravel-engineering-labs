<?php

namespace Tests\Unit\Labs\DataRetention;

use App\Labs\DataRetention\LegalHoldExample;
use PHPUnit\Framework\TestCase;

final class LegalHoldExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new LegalHoldExample())->purge(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Legal hold', $result['phase']);
    }
}
