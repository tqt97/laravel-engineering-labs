<?php

namespace Tests\Unit\Labs\FileDeduplication;

use App\Labs\FileDeduplication\ContentAddressedStorageExample;
use PHPUnit\Framework\TestCase;

final class ContentAddressedStorageExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ContentAddressedStorageExample())->store(['sha256' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Content-addressed storage', $result['phase']);
    }
}
