<?php

namespace Tests\Unit\Labs\Pagination;

use App\Labs\Pagination\StableOrderExample;
use PHPUnit\Framework\TestCase;

final class StableOrderExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new StableOrderExample())->paginate(['cursor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Stable ordering', $result['phase']);
    }
}
