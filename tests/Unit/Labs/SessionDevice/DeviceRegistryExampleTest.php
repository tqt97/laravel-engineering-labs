<?php

namespace Tests\Unit\Labs\SessionDevice;

use App\Labs\SessionDevice\DeviceRegistryExample;
use PHPUnit\Framework\TestCase;

final class DeviceRegistryExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new DeviceRegistryExample())->revoke(['session_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Device registry', $result['phase']);
    }
}
