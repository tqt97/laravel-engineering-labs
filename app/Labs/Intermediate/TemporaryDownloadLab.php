<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class TemporaryDownloadLab extends AbstractIntermediateLab
{
    protected string $key = 'temporary-download';
    protected string $title = 'Temporary private download URL';
    protected string $category = 'Security';
    protected string $summary = 'Link private bị chia sẻ hoặc tồn tại quá lâu.';
    protected string $problem = 'Link private bị chia sẻ hoặc tồn tại quá lâu.';
    protected string $invariant = 'Download cần authorization hợp lệ, signature đúng và chưa hết hạn.';

    public function controls(): array
    {
        return [
            ['name' => 'authorized', 'label' => 'Authorized', 'type' => 'select', 'options' => ['yes' => 'Có quyền', 'no' => 'Không quyền']],
            ['name' => 'expires_in', 'label' => 'Expires In', 'type' => 'number', 'value' => '60'],
            ['name' => 'after_seconds', 'label' => 'After Seconds', 'type' => 'number', 'value' => '90']
        ];
    }

    public function run(array $input): array
    {
        $auth=$this->str($input,'authorized','yes')==='yes';$expires=$this->int($input,'expires_in',60,1,86400);$after=$this->int($input,'after_seconds',90,0,864000);$ev=[];if(!$auth){$ev[]=LabEvidence::row('authorize','rejected','User không có quyền với file dù URL còn signature.');$out='denied';}elseif($after>$expires){$ev[]=LabEvidence::row('expiry','expired','Signed URL đã hết hạn.',['expires_in'=>$expires,'requested_after'=>$after]);$out='expired';}else{$ev[]=LabEvidence::row('signature','success','Authorization + signature + expiry đều hợp lệ.');$out='allowed';}return LabEvidence::result($out,['authorized'=>$auth?'yes':'no','expires_in'=>$expires,'after'=>$after],$ev);
    }
}
