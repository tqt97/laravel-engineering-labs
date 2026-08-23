<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\WorkflowOrdersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class WorkflowOrdersRecord extends Model
{
    /** @use HasFactory<WorkflowOrdersRecordFactory> */
    use HasFactory;

    protected $table = 'workflow_orders';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
