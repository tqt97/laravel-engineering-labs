<?php

namespace Tests\Unit\Labs\Pagination;

use App\Labs\Pagination\IndexAwareQueryExample;
use PHPUnit\Framework\TestCase;

final class IndexAwareQueryExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new IndexAwareQueryExample())->paginate(['cursor' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Index-aware query', $result['phase']);
    }
}
