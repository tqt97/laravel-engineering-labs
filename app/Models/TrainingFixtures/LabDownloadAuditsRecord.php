<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabDownloadAuditsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabDownloadAuditsRecord extends Model
{
    /** @use HasFactory<LabDownloadAuditsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_download_audits';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'accessed_at' => 'datetime',
        ];
    }
}
