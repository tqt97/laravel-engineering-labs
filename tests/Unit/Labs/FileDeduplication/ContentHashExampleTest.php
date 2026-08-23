<?php

namespace Tests\Unit\Labs\FileDeduplication;

use App\Labs\FileDeduplication\ContentHashExample;
use PHPUnit\Framework\TestCase;

final class ContentHashExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ContentHashExample())->store(['sha256' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Content hash', $result['phase']);
    }
}
