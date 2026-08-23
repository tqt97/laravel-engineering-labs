<?php

namespace Tests\Unit\Labs\FormDraft;

use App\Labs\FormDraft\ConflictPolicyExample;
use PHPUnit\Framework\TestCase;

final class ConflictPolicyExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ConflictPolicyExample())->save(['version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Conflict policy', $result['phase']);
    }
}
