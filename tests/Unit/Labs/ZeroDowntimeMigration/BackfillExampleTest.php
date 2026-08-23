<?php

namespace Tests\Unit\Labs\ZeroDowntimeMigration;

use App\Labs\ZeroDowntimeMigration\BackfillExample;
use PHPUnit\Framework\TestCase;

final class BackfillExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new BackfillExample())->migrate(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Online backfill', $result['phase']);
    }
}
