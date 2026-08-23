<?php

namespace Tests\Unit\Labs\ZeroDowntimeMigration;

use App\Labs\ZeroDowntimeMigration\ExpandSchemaExample;
use PHPUnit\Framework\TestCase;

final class ExpandSchemaExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ExpandSchemaExample())->migrate(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Expand schema', $result['phase']);
    }
}
