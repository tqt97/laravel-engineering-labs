<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\MigrationDemoCustomersRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class MigrationDemoCustomersRecord extends Model
{
    /** @use HasFactory<MigrationDemoCustomersRecordFactory> */
    use HasFactory;

    protected $table = 'migration_demo_customers';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'backfilled_at' => 'datetime',
        ];
    }
}
