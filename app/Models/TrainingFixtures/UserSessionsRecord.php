<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserSessionsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserSessionsRecord extends Model
{
    /** @use HasFactory<UserSessionsRecordFactory> */
    use HasFactory;

    protected $table = 'user_sessions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
