<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserImportRowsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserImportRowsRecord extends Model
{
    /** @use HasFactory<UserImportRowsRecordFactory> */
    use HasFactory;

    protected $table = 'user_import_rows';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'errors' => 'array',
        ];
    }
}
