<?php

namespace Tests\Unit\Labs\ThirdPartySync;

use App\Labs\ThirdPartySync\ThirdPartySyncDesign;
use PHPUnit\Framework\TestCase;

final class ThirdPartySyncDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ThirdPartySyncDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('vendor-adapter', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
