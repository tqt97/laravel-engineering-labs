<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class AsyncSearchIndexLab extends AbstractIntermediateLab
{
    protected string $key = 'async-search-index';
    protected string $title = 'Search indexing async';
    protected string $category = 'Eventual Consistency';
    protected string $summary = 'DB commit xong nhưng search index chưa cập nhật.';
    protected string $problem = 'DB commit xong nhưng search index chưa cập nhật.';
    protected string $invariant = 'Mọi version đã commit phải cuối cùng được index và event duplicate không làm rollback version.';

    public function controls(): array
    {
        return [
            ['name' => 'db_version', 'label' => 'Db Version', 'type' => 'number', 'value' => '8'],
            ['name' => 'index_version', 'label' => 'Index Version', 'type' => 'number', 'value' => '6'],
            ['name' => 'duplicate_event', 'label' => 'Duplicate Event', 'type' => 'select', 'options' => ['no' => 'Event mới', 'yes' => 'Duplicate']]
        ];
    }

    public function run(array $input): array
    {
        $db=$this->int($input,'db_version',8,0,999);$idx=$this->int($input,'index_version',6,0,999);$dup=$this->str($input,'duplicate_event','no')==='yes';$ev=[LabEvidence::row('compare',$idx<$db?'warning':'success','So sánh aggregate version giữa DB và search index.',['db'=>$db,'index'=>$idx])];if($dup&&$idx>=$db){$ev[]=LabEvidence::row('event','replayed','Duplicate/outdated event không ghi rollback index.');$after=$idx;}else{$after=max($idx,$db);$ev[]=LabEvidence::row('reindex','success','Apply version monotonic từ outbox/reindex worker.',['after'=>$after]);}return LabEvidence::result('converged',['db_version'=>$db,'index_before'=>$idx,'index_after'=>$after],$ev);
    }
}
