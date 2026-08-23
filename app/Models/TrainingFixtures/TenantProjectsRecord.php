<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\TenantProjectsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class TenantProjectsRecord extends Model
{
    /** @use HasFactory<TenantProjectsRecordFactory> */
    use HasFactory;

    protected $table = 'tenant_projects';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
