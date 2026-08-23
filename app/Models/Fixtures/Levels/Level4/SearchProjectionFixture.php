<?php

namespace App\Models\Fixtures\Levels\Level4;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class SearchProjectionFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_search_projection';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level4\SearchProjectionFactory { return \Database\Factories\Levels\Level4\SearchProjectionFactory::new(); }
}
