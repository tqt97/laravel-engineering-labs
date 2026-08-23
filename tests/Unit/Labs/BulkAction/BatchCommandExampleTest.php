<?php

namespace Tests\Unit\Labs\BulkAction;

use App\Labs\BulkAction\BatchCommandExample;
use PHPUnit\Framework\TestCase;

final class BatchCommandExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new BatchCommandExample())->dispatch(['batch_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Batch command', $result['phase']);
    }
}
