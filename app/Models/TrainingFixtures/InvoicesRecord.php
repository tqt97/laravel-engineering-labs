<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\InvoicesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class InvoicesRecord extends Model
{
    /** @use HasFactory<InvoicesRecordFactory> */
    use HasFactory;

    protected $table = 'invoices';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
            'customer_snapshot' => 'array',
        ];
    }
}
