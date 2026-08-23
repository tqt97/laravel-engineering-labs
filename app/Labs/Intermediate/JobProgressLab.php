<?php

namespace App\Labs\Intermediate;

use App\Labs\Support\AbstractIntermediateLab;
use App\Labs\Support\LabEvidence;

final class JobProgressLab extends AbstractIntermediateLab
{
    protected string $key = 'job-progress';
    protected string $title = 'Job progress theo phần trăm';
    protected string $category = 'Async';
    protected string $summary = 'Import/export lâu khiến user không biết còn bao lâu.';
    protected string $problem = 'Import/export lâu khiến user không biết còn bao lâu.';
    protected string $invariant = 'Progress phải đơn điệu, không vượt 100% và phản ánh checkpoint đã commit.';

    public function controls(): array
    {
        return [
            ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'value' => '1000'],
            ['name' => 'processed', 'label' => 'Processed', 'type' => 'number', 'value' => '430']
        ];
    }

    public function run(array $input): array
    {
        $total=$this->int($input,'total',1000,1,10000000);$done=$this->int($input,'processed',430,0,$total);$pct=min(100,round($done/$total*100,1));$ev=[LabEvidence::row('checkpoint','success','Chỉ tăng progress sau khi chunk đã commit.',['processed'=>$done]),LabEvidence::row('publish','info','UI poll/SSE đọc materialized progress, không tự đoán từ queue length.')];return LabEvidence::result($done===$total?'complete':'running',['processed'=>$done,'total'=>$total,'progress'=>$pct.'%'],$ev);
    }
}
