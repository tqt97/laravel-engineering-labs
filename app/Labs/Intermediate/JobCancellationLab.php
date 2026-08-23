<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class JobCancellationLab extends AbstractIntermediateLab
{
    protected string $key = 'job-cancellation';
    protected string $title = 'Cancel long-running job';
    protected string $category = 'Async';
    protected string $summary = 'User muốn dừng job nhưng worker đang xử lý hàng nghìn item.';
    protected string $problem = 'User muốn dừng job nhưng worker đang xử lý hàng nghìn item.';
    protected string $invariant = 'Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.';

    public function controls(): array
    {
        return [
            ['name' => 'total_chunks', 'label' => 'Total Chunks', 'type' => 'number', 'value' => '20'],
            ['name' => 'cancel_at', 'label' => 'Cancel At', 'type' => 'number', 'value' => '7']
        ];
    }

    public function run(array $input): array
    {
        $total=$this->int($input,'total_chunks',20,1,1000);$cancel=$this->int($input,'cancel_at',7,1,$total);$ev=[];for($i=1;$i<=$cancel;$i++){$ev[]=LabEvidence::row('chunk-'.$i,$i===$cancel?'blocked':'success',$i===$cancel?'Cancellation flag observed at safe checkpoint; stop before next chunk.':'Chunk committed.');}return LabEvidence::result('cancelled',['committed_chunks'=>$cancel-1,'remaining'=>$total-$cancel+1],$ev);
    }
}
