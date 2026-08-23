<?php

namespace Tests\Unit\Labs\UniqueSlug;

use App\Labs\UniqueSlug\ConflictRetryExample;
use PHPUnit\Framework\TestCase;

final class ConflictRetryExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ConflictRetryExample())->allocate(['base_slug' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Conflict retry', $result['phase']);
    }
}
