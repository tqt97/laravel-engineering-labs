<?php

namespace Tests\Unit\Labs\WebhookIngestion;

use App\Labs\WebhookIngestion\SignatureVerificationExample;
use PHPUnit\Framework\TestCase;

final class SignatureVerificationExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new SignatureVerificationExample())->ingest(['event_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Signature verification', $result['phase']);
    }
}
