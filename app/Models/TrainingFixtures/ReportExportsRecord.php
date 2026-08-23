<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ReportExportsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ReportExportsRecord extends Model
{
    /** @use HasFactory<ReportExportsRecordFactory> */
    use HasFactory;

    protected $table = 'report_exports';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'completed_at' => 'datetime',
        ];
    }
}
