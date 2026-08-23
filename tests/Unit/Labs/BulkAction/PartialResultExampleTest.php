<?php

namespace Tests\Unit\Labs\BulkAction;

use App\Labs\BulkAction\PartialResultExample;
use PHPUnit\Framework\TestCase;

final class PartialResultExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new PartialResultExample())->dispatch(['batch_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Partial result', $result['phase']);
    }
}
