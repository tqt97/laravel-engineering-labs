<?php

namespace Tests\Unit\Labs\NotificationDigest;

use App\Labs\NotificationDigest\DigestCollectorExample;
use PHPUnit\Framework\TestCase;

final class DigestCollectorExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DigestCollectorExample())->collect(['notification_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Digest collector', $result['phase']);
    }
}
