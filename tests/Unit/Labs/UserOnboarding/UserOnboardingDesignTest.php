<?php

namespace Tests\Unit\Labs\UserOnboarding;

use App\Labs\UserOnboarding\UserOnboardingDesign;
use PHPUnit\Framework\TestCase;

final class UserOnboardingDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new UserOnboardingDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('resume-checkpoint', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
