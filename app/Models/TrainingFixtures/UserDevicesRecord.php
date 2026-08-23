<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserDevicesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserDevicesRecord extends Model
{
    /** @use HasFactory<UserDevicesRecordFactory> */
    use HasFactory;

    protected $table = 'user_devices';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
