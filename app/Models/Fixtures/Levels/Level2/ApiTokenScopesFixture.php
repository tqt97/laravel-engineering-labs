<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ApiTokenScopesFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_api_token_scopes';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\ApiTokenScopesFactory { return \Database\Factories\Levels\Level2\ApiTokenScopesFactory::new(); }
}
