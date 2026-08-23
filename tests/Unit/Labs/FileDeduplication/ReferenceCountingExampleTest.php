<?php

namespace Tests\Unit\Labs\FileDeduplication;

use App\Labs\FileDeduplication\ReferenceCountingExample;
use PHPUnit\Framework\TestCase;

final class ReferenceCountingExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ReferenceCountingExample())->store(['sha256' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Reference counting', $result['phase']);
    }
}
