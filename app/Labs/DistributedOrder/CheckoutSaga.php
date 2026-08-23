<?php

declare(strict_types=1);

namespace App\Labs\DistributedOrder;

final class CheckoutSaga { public function __construct(private array $steps) {} public function run(array $context=[]): array { $done=[]; try { foreach($this->steps as $step){$step->execute($context);$done[]=$step;} return $context; } catch(\Throwable $e){ foreach(array_reverse($done) as $step){$step->compensate($context);} throw $e; } } }
