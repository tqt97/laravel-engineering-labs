<?php

namespace Tests\Unit\Labs\OrderNumber;

use App\Labs\OrderNumber\AtomicAllocationExample;
use PHPUnit\Framework\TestCase;

final class AtomicAllocationExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new AtomicAllocationExample())->next(['sequence_key' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Atomic allocation', $result['phase']);
    }
}
