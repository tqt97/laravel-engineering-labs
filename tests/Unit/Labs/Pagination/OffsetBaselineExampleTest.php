<?php

namespace Tests\Unit\Labs\Pagination;

use App\Labs\Pagination\OffsetBaselineExample;
use PHPUnit\Framework\TestCase;

final class OffsetBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new OffsetBaselineExample())->paginate(['cursor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Offset baseline', $result['phase']);
    }
}
