<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CategoryTreeFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_category_tree';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\CategoryTreeFactory { return \Database\Factories\Levels\Level1\CategoryTreeFactory::new(); }
}
