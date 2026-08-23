<?php
namespace Tests\Unit\Labs\UserOnboarding;
use App\Labs\UserOnboarding\OnboardingStep;
use App\Labs\UserOnboarding\OnboardingProgress;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new OnboardingProgress(); $p->complete(OnboardingStep::PROFILE); $this->assertSame(OnboardingStep::SECURITY,$p->current()); }
}
