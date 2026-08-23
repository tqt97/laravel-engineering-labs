<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\ConsumedMessagesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class ConsumedMessagesRecord extends Model
{
    /** @use HasFactory<ConsumedMessagesRecordFactory> */
    use HasFactory;

    protected $table = 'consumed_messages';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'consumed_at' => 'datetime',
        ];
    }
}
