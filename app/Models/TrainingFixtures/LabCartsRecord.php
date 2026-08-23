<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabCartsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabCartsRecord extends Model
{
    /** @use HasFactory<LabCartsRecordFactory> */
    use HasFactory;

    protected $table = 'lab_carts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revalidated_at' => 'datetime',
        ];
    }
}
