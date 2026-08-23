<?php

namespace Tests\Unit\Labs\SoftDeleteLifecycle;

use App\Labs\SoftDeleteLifecycle\DeleteBaselineExample;
use PHPUnit\Framework\TestCase;

final class DeleteBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DeleteBaselineExample())->transition(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Delete baseline', $result['phase']);
    }
}
