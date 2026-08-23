<?php
declare(strict_types=1);
namespace Tests\Unit\Labs\HighScale;
use App\Labs\HighScale\{BottleneckEvidence,ScalingDecision};
use PHPUnit\Framework\TestCase;
final class DecisionTest extends TestCase { public function test_database_pressure_does_not_recommend_blind_app_scaling(): void { $d=(new ScalingDecision())->decide(new BottleneckEvidence(0.3,0.95,20,400)); self::assertSame('optimize_database_before_adding_app_nodes',$d); } }
