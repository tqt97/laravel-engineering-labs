<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class EmailChangeLab extends AbstractIntermediateLab
{
    protected string $key = 'email-change';
    protected string $title = 'Đổi email tài khoản an toàn';
    protected string $category = 'Security';
    protected string $summary = 'Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.';
    protected string $problem = 'Đổi email trực tiếp có thể chiếm tài khoản hoặc va chạm unique email.';
    protected string $invariant = 'Email hiện tại chỉ thay sau khi email mới được verify và vẫn unique.';

    public function controls(): array
    {
        return [
            ['name' => 'new_email', 'label' => 'New Email', 'type' => 'text', 'value' => 'new@example.com'],
            ['name' => 'verified', 'label' => 'Verified', 'type' => 'select', 'options' => ['no' => 'Chưa verify', 'yes' => 'Đã verify']]
        ];
    }

    public function run(array $input): array
    {
        $new=$this->str($input,'new_email','new@example.com');$verified=$this->str($input,'verified','no')==='yes';$s=$this->state->get($this->key,['current'=>'old@example.com','pending'=>null]);$s['pending']=$new;$ev=[LabEvidence::row('request','pending','Email mới được lưu ở pending state, chưa thay identity chính.',['pending'=>$new])];
        if($verified){$s['current']=$new;$s['pending']=null;$ev[]=LabEvidence::row('verify','success','Token hợp lệ; promote pending email thành current.');$out='changed';}else{$ev[]=LabEvidence::row('verify','blocked','Chưa verify nên current email không đổi.');$out='pending';}
        $this->state->put($this->key,$s);return LabEvidence::result($out,['current'=>$s['current'],'pending'=>$s['pending']??'-'],$ev,$s);
    }
}
