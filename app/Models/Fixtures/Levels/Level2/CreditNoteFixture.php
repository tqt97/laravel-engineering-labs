<?php

namespace App\Models\Fixtures\Levels\Level2;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class CreditNoteFixture extends Model
{
    use HasFactory;
    protected $table = 'lab_credit_note';
    protected $guarded = [];
    protected static function newFactory(): \Database\Factories\Levels\Level2\CreditNoteFactory { return \Database\Factories\Levels\Level2\CreditNoteFactory::new(); }
}
