<?php
namespace App\Labs\FeatureFlag;
final readonly class FlagContext { public function __construct(public string $flag,public string $actorId,public int $percentage) {} }
final readonly class FlagDecision { public function __construct(public bool $enabled,public string $reason) {} }
final class PercentageRollout { public function decide(FlagContext $c): FlagDecision { if($c->percentage<=0)return new FlagDecision(false,'rollout_0'); if($c->percentage>=100)return new FlagDecision(true,'rollout_100'); $bucket=hexdec(substr(hash('sha256',$c->flag.':'.$c->actorId),0,8))%100; return new FlagDecision($bucket<$c->percentage,'deterministic_bucket_'.$bucket); } }
