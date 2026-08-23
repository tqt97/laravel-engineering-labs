<?php

namespace App\Models\Labs;

use Database\Factories\Labs\DownloadAuditRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DownloadAuditRecord extends Model
{
    /** @use HasFactory<DownloadAuditRecordFactory> */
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
