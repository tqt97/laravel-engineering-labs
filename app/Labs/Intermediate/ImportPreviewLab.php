<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ImportPreviewLab extends AbstractIntermediateLab
{
    protected string $key = 'import-preview';
    protected string $title = 'Import có preview trước commit';
    protected string $category = 'Data Pipeline';
    protected string $summary = 'File import sai nhưng dữ liệu đã ghi nửa chừng.';
    protected string $problem = 'File import sai nhưng dữ liệu đã ghi nửa chừng.';
    protected string $invariant = 'Preview không tạo side effect; commit chỉ chạy khi toàn bộ row đạt policy.';

    public function controls(): array
    {
        return [
            ['name' => 'rows', 'label' => 'Rows', 'type' => 'number', 'value' => '100'],
            ['name' => 'invalid_rows', 'label' => 'Invalid Rows', 'type' => 'number', 'value' => '3'],
            ['name' => 'action', 'label' => 'Action', 'type' => 'select', 'options' => ['preview' => 'Preview', 'commit' => 'Commit']]
        ];
    }

    public function run(array $input): array
    {
        $rows=$this->int($input,'rows',100,1,100000);$invalid=$this->int($input,'invalid_rows',3,0,$rows);$action=$this->str($input,'action','preview');$ev=[];$valid=$rows-$invalid;
        $ev[]=LabEvidence::row('stage','success','Parse vào staging/preflight result, chưa ghi domain table.',['rows'=>$rows]);$ev[]=LabEvidence::row('validate',$invalid===0?'success':'warning','Validation hoàn tất.',['valid'=>$valid,'invalid'=>$invalid]);
        if($action==='commit'&&$invalid>0){$ev[]=LabEvidence::row('commit','blocked','Commit bị chặn vì preview còn row lỗi.');$out='blocked';}elseif($action==='commit'){$ev[]=LabEvidence::row('commit','success','Commit toàn batch trong transaction.',['committed'=>$valid]);$out='committed';}else{$out='preview';}
        return LabEvidence::result($out,['rows'=>$rows,'valid'=>$valid,'invalid'=>$invalid],$ev);
    }
}
