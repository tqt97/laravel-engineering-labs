<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabEmailChangesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabEmailChangesRecord extends Model
{
    /** @use HasFactory<LabEmailChangesRecordFactory> */
    use HasFactory;

    protected $table = 'lab_email_changes';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
            'applied_at' => 'datetime',
        ];
    }
}
