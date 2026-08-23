<?php

namespace Tests\Unit\Labs\WebhookIngestion;

use App\Labs\WebhookIngestion\EndpointBaselineExample;
use PHPUnit\Framework\TestCase;

final class EndpointBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new EndpointBaselineExample())->ingest(['event_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Endpoint baseline', $result['phase']);
    }
}
