<?php

namespace Tests\Unit\Labs\UniqueSlug;

use App\Labs\UniqueSlug\ExistsCheckBaselineExample;
use PHPUnit\Framework\TestCase;

final class ExistsCheckBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ExistsCheckBaselineExample())->allocate(['base_slug' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Exists check baseline', $result['phase']);
    }
}
