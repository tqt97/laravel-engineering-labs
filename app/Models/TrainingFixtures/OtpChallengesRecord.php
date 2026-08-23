<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\OtpChallengesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class OtpChallengesRecord extends Model
{
    /** @use HasFactory<OtpChallengesRecordFactory> */
    use HasFactory;

    protected $table = 'otp_challenges';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
        ];
    }
}
