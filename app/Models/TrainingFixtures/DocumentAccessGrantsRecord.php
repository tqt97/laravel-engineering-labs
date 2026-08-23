<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\DocumentAccessGrantsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class DocumentAccessGrantsRecord extends Model
{
    /** @use HasFactory<DocumentAccessGrantsRecordFactory> */
    use HasFactory;

    protected $table = 'document_access_grants';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
