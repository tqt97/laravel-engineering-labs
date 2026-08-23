<?php

namespace Tests\Unit\Labs\OrderNumber;

use App\Labs\OrderNumber\SequenceRowExample;
use PHPUnit\Framework\TestCase;

final class SequenceRowExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SequenceRowExample())->next(['sequence_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Sequence row', $result['phase']);
    }
}
