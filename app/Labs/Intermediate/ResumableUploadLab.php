<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class ResumableUploadLab extends AbstractIntermediateLab
{
    protected string $key = 'resumable-upload';
    protected string $title = 'Upload file lớn resumable';
    protected string $category = 'Data Pipeline';
    protected string $summary = 'Network rớt giữa upload làm user phải gửi lại toàn bộ file.';
    protected string $problem = 'Network rớt giữa upload làm user phải gửi lại toàn bộ file.';
    protected string $invariant = 'Chunk chỉ được commit một lần, checksum phải đúng và finalize chỉ khi đủ chunk.';

    public function controls(): array
    {
        return [
            ['name' => 'total_chunks', 'label' => 'Total Chunks', 'type' => 'number', 'value' => '5'],
            ['name' => 'received_chunks', 'label' => 'Received Chunks', 'type' => 'number', 'value' => '3'],
            ['name' => 'checksum', 'label' => 'Checksum', 'type' => 'select', 'options' => ['ok' => 'Checksum đúng', 'bad' => 'Checksum sai']]
        ];
    }

    public function run(array $input): array
    {
        $total=$this->int($input,'total_chunks',5,1,1000);$received=$this->int($input,'received_chunks',3,0,$total);$checksum=$this->str($input,'checksum','ok');$ev=[];
        if($checksum!=='ok'){$ev[]=LabEvidence::row('checksum','rejected','Chunk checksum sai; không được mark committed.');return LabEvidence::result('checksum_failed',['committed'=>$received,'total'=>$total],$ev);}
        $ev[]=LabEvidence::row('manifest','success','Server chỉ yêu cầu upload các chunk còn thiếu.',['missing'=>$total-$received]);$complete=$received===$total;$ev[]=LabEvidence::row('finalize',$complete?'success':'pending',$complete?'Đủ chunk, có thể finalize atomically.':'Chưa đủ chunk, giữ upload session để resume.');return LabEvidence::result($complete?'complete':'resumable',['received'=>$received,'missing'=>$total-$received,'progress'=>round($received/$total*100,1).'%'],$ev);
    }
}
