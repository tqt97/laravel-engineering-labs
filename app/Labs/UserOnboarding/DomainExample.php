<?php
namespace App\Labs\UserOnboarding;
enum OnboardingStep:string { case PROFILE='profile'; case SECURITY='security'; case PREFERENCES='preferences'; case COMPLETED='completed'; }
final class OnboardingProgress { public function __construct(private OnboardingStep $step=OnboardingStep::PROFILE) {} public function current(): OnboardingStep{return $this->step;} public function complete(OnboardingStep $step): void { if($step!==$this->step) throw new \DomainException('out_of_order'); $this->step=match($step){OnboardingStep::PROFILE=>OnboardingStep::SECURITY,OnboardingStep::SECURITY=>OnboardingStep::PREFERENCES,OnboardingStep::PREFERENCES=>OnboardingStep::COMPLETED,OnboardingStep::COMPLETED=>OnboardingStep::COMPLETED}; } }
