<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WorkflowProcessManagerFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_workflow_process_manager';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\WorkflowProcessManagerFactory { return \Database\Factories\Levels\Level4\WorkflowProcessManagerFactory::new(); }
}
