<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\EmailVerificationTokensRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EmailVerificationTokensRecord extends Model
{
    /** @use HasFactory<EmailVerificationTokensRecordFactory> */
    use HasFactory;

    protected $table = 'email_verification_tokens';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
            'last_sent_at' => 'datetime',
        ];
    }
}
