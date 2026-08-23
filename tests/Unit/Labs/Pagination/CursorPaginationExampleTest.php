<?php

namespace Tests\Unit\Labs\Pagination;

use App\Labs\Pagination\CursorPaginationExample;
use PHPUnit\Framework\TestCase;

final class CursorPaginationExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new CursorPaginationExample())->paginate(['cursor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Cursor pagination', $result['phase']);
    }
}
