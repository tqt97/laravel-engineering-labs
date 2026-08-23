<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\SlugArticlesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SlugArticlesRecord extends Model
{
    /** @use HasFactory<SlugArticlesRecordFactory> */
    use HasFactory;

    protected $table = 'slug_articles';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
