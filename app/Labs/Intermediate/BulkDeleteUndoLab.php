<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class BulkDeleteUndoLab extends AbstractIntermediateLab
{
    protected string $key = 'bulk-delete-undo';
    protected string $title = 'Bulk delete có undo window';
    protected string $category = 'Data Lifecycle';
    protected string $summary = 'User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.';
    protected string $problem = 'User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.';
    protected string $invariant = 'Undo chỉ phục hồi batch còn trong window và không phá record đã bị thay đổi sau delete.';

    public function controls(): array
    {
        return [
            ['name' => 'count', 'label' => 'Count', 'type' => 'number', 'value' => '120'],
            ['name' => 'undo_after_minutes', 'label' => 'Undo After Minutes', 'type' => 'number', 'value' => '8'],
            ['name' => 'undo_window', 'label' => 'Undo Window', 'type' => 'number', 'value' => '10']
        ];
    }

    public function run(array $input): array
    {
        $count=$this->int($input,'count',120,1,100000);$after=$this->int($input,'undo_after_minutes',8,0,10000);$window=$this->int($input,'undo_window',10,1,10000);$allowed=$after<=$window;$ev=[LabEvidence::row('delete','success','Batch được soft-delete và gắn undo token.',['count'=>$count]),LabEvidence::row('undo',$allowed?'success':'expired',$allowed?'Undo token còn hiệu lực; restore batch với conflict check.':'Undo window đã hết; chuyển sang retention/purge policy.',['after'=>$after,'window'=>$window])];return LabEvidence::result($allowed?'restored':'expired',['deleted'=>$count,'restored'=>$allowed?$count:0],$ev);
    }
}
