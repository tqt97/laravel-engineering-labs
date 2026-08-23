<?php

namespace Tests\Unit\Labs\SoftDeleteLifecycle;

use App\Labs\SoftDeleteLifecycle\RestoreConflictExample;
use PHPUnit\Framework\TestCase;

final class RestoreConflictExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new RestoreConflictExample())->transition(['record_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Restore conflict policy', $result['phase']);
    }
}
