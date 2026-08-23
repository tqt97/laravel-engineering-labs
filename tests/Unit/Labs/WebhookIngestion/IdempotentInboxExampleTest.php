<?php

namespace Tests\Unit\Labs\WebhookIngestion;

use App\Labs\WebhookIngestion\IdempotentInboxExample;
use PHPUnit\Framework\TestCase;

final class IdempotentInboxExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new IdempotentInboxExample())->ingest(['event_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Idempotent inbox', $result['phase']);
    }
}
