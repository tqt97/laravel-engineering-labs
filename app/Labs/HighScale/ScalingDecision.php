<?php
declare(strict_types=1);
namespace App\Labs\HighScale;
final class ScalingDecision { public function decide(BottleneckEvidence $evidence): string { return match($evidence->primaryPressure()){ 'database'=>'optimize_database_before_adding_app_nodes', 'application_cpu'=>'scale_application_pool', 'queue_backlog'=>'apply_backpressure_and_scale_workers', default=>'measure_more_before_scaling', }; } }
