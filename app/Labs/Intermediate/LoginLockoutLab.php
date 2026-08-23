<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class LoginLockoutLab extends AbstractIntermediateLab
{
    protected string $key = 'login-lockout';
    protected string $title = 'Login lockout chống brute force';
    protected string $category = 'Security';
    protected string $summary = 'Sai password liên tục tạo bề mặt brute-force.';
    protected string $problem = 'Sai password liên tục tạo bề mặt brute-force.';
    protected string $invariant = 'Sau ngưỡng failure trong cửa sổ thời gian, login bị khóa tạm và có audit evidence.';

    public function controls(): array
    {
        return [
            ['name' => 'attempts', 'label' => 'Attempts', 'type' => 'number', 'value' => '6'],
            ['name' => 'threshold', 'label' => 'Threshold', 'type' => 'number', 'value' => '5']
        ];
    }

    public function run(array $input): array
    {
        $attempts=$this->int($input,'attempts',6,0,100);$threshold=$this->int($input,'threshold',5,1,20);$locked=$attempts>=$threshold;$ev=[];
        for($i=1;$i<=min($attempts,$threshold+1);$i++){$ev[]=LabEvidence::row('attempt-'.$i,$i>=$threshold?'blocked':'warning',$i>=$threshold?'Lockout threshold reached.':'Sai credential được ghi vào sliding window.',['attempt'=>$i]);}
        return LabEvidence::result($locked?'locked':'allowed',['attempts'=>$attempts,'threshold'=>$threshold,'locked'=>$locked?'yes':'no'],$ev);
    }
}
