<?php

namespace App\Models\Fixtures\Levels\Level1;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DownloadOneTimeTokenFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_download_one_time_token';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level1\DownloadOneTimeTokenFactory { return \Database\Factories\Levels\Level1\DownloadOneTimeTokenFactory::new(); }
}
