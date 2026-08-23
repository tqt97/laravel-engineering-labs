<?php

namespace Tests\Unit\Labs\WebhookIngestion;

use App\Labs\WebhookIngestion\AsyncProcessingExample;
use PHPUnit\Framework\TestCase;

final class AsyncProcessingExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new AsyncProcessingExample())->ingest(['event_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Async processing', $result['phase']);
    }
}
