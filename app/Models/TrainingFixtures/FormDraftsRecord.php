<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\FormDraftsRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class FormDraftsRecord extends Model
{
    /** @use HasFactory<FormDraftsRecordFactory> */
    use HasFactory;

    protected $table = 'form_drafts';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }
}
