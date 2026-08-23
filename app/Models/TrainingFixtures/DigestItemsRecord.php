<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\DigestItemsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DigestItemsRecord extends Model
{
    /** @use HasFactory<DigestItemsRecordFactory> */
    use HasFactory;

    protected $table = 'digest_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
