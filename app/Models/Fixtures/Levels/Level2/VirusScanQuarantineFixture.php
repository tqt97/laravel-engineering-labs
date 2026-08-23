<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class VirusScanQuarantineFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_virus_scan_quarantine';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\VirusScanQuarantineFactory { return \Database\Factories\Levels\Level2\VirusScanQuarantineFactory::new(); }
}
