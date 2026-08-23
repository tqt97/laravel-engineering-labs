<?php
namespace App\Labs\StockAlert;
final class LowStockState { public function transition(int $stock,int $threshold,bool $alreadyBelow): array { $below=$stock < $threshold; return ['below'=>$below,'send_alert'=>$below && !$alreadyBelow,'reset'=>!$below && $alreadyBelow]; } }
