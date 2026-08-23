<?php

namespace Tests\Unit\Labs\FormDraft;

use App\Labs\FormDraft\OptimisticLockExample;
use PHPUnit\Framework\TestCase;

final class OptimisticLockExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new OptimisticLockExample())->save(['version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Optimistic lock', $result['phase']);
    }
}
