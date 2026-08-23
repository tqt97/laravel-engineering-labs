<?php

namespace App\Models\Fixtures\Levels\Level3;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TamperEvidentAuditFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_tamper_evident_audit';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level3\TamperEvidentAuditFactory { return \Database\Factories\Levels\Level3\TamperEvidentAuditFactory::new(); }
}
