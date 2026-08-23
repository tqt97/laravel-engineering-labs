<?php

namespace Tests\Unit\Labs\ZeroDowntimeMigration;

use App\Labs\ZeroDowntimeMigration\BlockingChangeExample;
use PHPUnit\Framework\TestCase;

final class BlockingChangeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new BlockingChangeExample())->migrate(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Blocking change', $result['phase']);
    }
}
