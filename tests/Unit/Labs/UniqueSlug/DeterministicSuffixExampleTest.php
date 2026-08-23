<?php

namespace Tests\Unit\Labs\UniqueSlug;

use App\Labs\UniqueSlug\DeterministicSuffixExample;
use PHPUnit\Framework\TestCase;

final class DeterministicSuffixExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DeterministicSuffixExample())->allocate(['base_slug' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Deterministic suffix', $result['phase']);
    }
}
