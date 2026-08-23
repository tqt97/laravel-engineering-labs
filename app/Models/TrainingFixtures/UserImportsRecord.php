<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\UserImportsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class UserImportsRecord extends Model
{
    /** @use HasFactory<UserImportsRecordFactory> */
    use HasFactory;

    protected $table = 'user_imports';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
