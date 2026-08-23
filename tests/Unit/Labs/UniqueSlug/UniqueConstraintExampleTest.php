<?php

namespace Tests\Unit\Labs\UniqueSlug;

use App\Labs\UniqueSlug\UniqueConstraintExample;
use PHPUnit\Framework\TestCase;

final class UniqueConstraintExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new UniqueConstraintExample())->allocate(['base_slug' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Unique constraint', $result['phase']);
    }
}
