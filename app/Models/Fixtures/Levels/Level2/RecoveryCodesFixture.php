<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class RecoveryCodesFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_recovery_codes';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\RecoveryCodesFactory { return \Database\Factories\Levels\Level2\RecoveryCodesFactory::new(); }
}
