<?php

namespace Tests\Unit\Labs\ZeroDowntimeMigration;

use App\Labs\ZeroDowntimeMigration\ContractSchemaExample;
use PHPUnit\Framework\TestCase;

final class ContractSchemaExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ContractSchemaExample())->migrate(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Contract schema', $result['phase']);
    }
}
