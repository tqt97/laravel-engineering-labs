<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ExportJobPlusSignedLinkFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_export_job_plus_signed_link';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ExportJobPlusSignedLinkFactory { return \Database\Factories\Levels\Level2\ExportJobPlusSignedLinkFactory::new(); }
}
