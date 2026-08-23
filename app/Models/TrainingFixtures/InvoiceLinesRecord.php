<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\InvoiceLinesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InvoiceLinesRecord extends Model
{
    /** @use HasFactory<InvoiceLinesRecordFactory> */
    use HasFactory;

    protected $table = 'invoice_lines';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
