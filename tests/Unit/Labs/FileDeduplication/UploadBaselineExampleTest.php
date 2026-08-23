<?php

namespace Tests\Unit\Labs\FileDeduplication;

use App\Labs\FileDeduplication\UploadBaselineExample;
use PHPUnit\Framework\TestCase;

final class UploadBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new UploadBaselineExample())->store(['sha256' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Upload baseline', $result['phase']);
    }
}
