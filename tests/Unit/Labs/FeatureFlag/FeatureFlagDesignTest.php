<?php

namespace Tests\Unit\Labs\FeatureFlag;

use App\Labs\FeatureFlag\FeatureFlagDesign;
use PHPUnit\Framework\TestCase;

final class FeatureFlagDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new FeatureFlagDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('target-specifications', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
