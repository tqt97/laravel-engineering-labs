<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\TenantsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TenantsRecord extends Model
{
    /** @use HasFactory<TenantsRecordFactory> */
    use HasFactory;

    protected $table = 'tenants';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
