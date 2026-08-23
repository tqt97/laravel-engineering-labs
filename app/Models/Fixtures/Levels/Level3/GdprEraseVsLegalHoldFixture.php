<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class GdprEraseVsLegalHoldFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_gdpr_erase_vs_legal_hold';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\GdprEraseVsLegalHoldFactory { return \Database\Factories\Levels\Level3\GdprEraseVsLegalHoldFactory::new(); }
}
