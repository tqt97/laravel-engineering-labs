<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TotpMfaFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_totp_mfa';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\TotpMfaFactory { return \Database\Factories\Levels\Level2\TotpMfaFactory::new(); }
}
