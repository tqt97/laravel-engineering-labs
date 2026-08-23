<?php

namespace Tests\Unit\Labs\UserOnboarding;

use App\Labs\UserOnboarding\UserOnboardingDesign;
use PHPUnit\Framework\TestCase;

final class UserOnboardingDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new UserOnboardingDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('onboarding-state', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
