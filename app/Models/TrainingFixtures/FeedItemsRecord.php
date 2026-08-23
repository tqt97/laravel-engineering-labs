<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\FeedItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FeedItemsRecord extends Model
{
    /** @use HasFactory<FeedItemsRecordFactory> */
    use HasFactory;

    protected $table = 'feed_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'payload' => 'array',
        ];
    }
}
