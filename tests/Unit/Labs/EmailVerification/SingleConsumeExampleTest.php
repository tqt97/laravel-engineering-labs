<?php

namespace Tests\Unit\Labs\EmailVerification;

use App\Labs\EmailVerification\SingleConsumeExample;
use PHPUnit\Framework\TestCase;

final class SingleConsumeExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SingleConsumeExample())->verify(['token_hash' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Single consume', $result['phase']);
    }
}
