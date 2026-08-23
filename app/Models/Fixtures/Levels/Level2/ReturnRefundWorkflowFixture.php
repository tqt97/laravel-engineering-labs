<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ReturnRefundWorkflowFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_return_refund_workflow';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ReturnRefundWorkflowFactory { return \Database\Factories\Levels\Level2\ReturnRefundWorkflowFactory::new(); }
}
