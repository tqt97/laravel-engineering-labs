<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class SensitiveExportLab extends AbstractIntermediateLab
{
    protected string $key = 'sensitive-export';
    protected string $title = 'CSV export bảo vệ dữ liệu nhạy cảm';
    protected string $category = 'Security';
    protected string $summary = 'Role khác nhau không được thấy cùng tập cột dữ liệu.';
    protected string $problem = 'Role khác nhau không được thấy cùng tập cột dữ liệu.';
    protected string $invariant = 'Projection/masking phải được quyết định server-side và audit được.';

    public function controls(): array
    {
        return [
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin', 'manager' => 'Manager', 'support' => 'Support']],
            ['name' => 'rows', 'label' => 'Rows', 'type' => 'number', 'value' => '100']
        ];
    }

    public function run(array $input): array
    {
        $role=$this->str($input,'role','support');$rows=$this->int($input,'rows',100,1,100000);$columns=['id','name','email','phone','salary'];$allowed=match($role){'admin'=>$columns,'manager'=>['id','name','email','phone'],'support'=>['id','name','email'],default=>['id','name']};$masked=array_values(array_diff($columns,$allowed));$ev=[LabEvidence::row('projection','success','Server-side projection theo role, không gửi cột cấm xuống browser.',['role'=>$role,'columns'=>$allowed]),LabEvidence::row('audit','info','Export event ghi actor, filter và projection policy.',['rows'=>$rows,'masked'=>$masked])];return LabEvidence::result('exportable',['rows'=>$rows,'visible_columns'=>count($allowed),'masked_columns'=>count($masked)],$ev);
    }
}
