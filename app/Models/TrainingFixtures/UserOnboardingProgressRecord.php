<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserOnboardingProgressRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserOnboardingProgressRecord extends Model
{
    /** @use HasFactory<UserOnboardingProgressRecordFactory> */
    use HasFactory;

    protected $table = 'user_onboarding_progress';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'completed_steps' => 'array',
            'payload' => 'array',
            'completed_at' => 'datetime',
        ];
    }
}
