<?php

namespace App\Models\Labs;

use Database\Factories\Labs\EmailDeliveryRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class EmailDeliveryRecord extends Model
{
    /** @use HasFactory<EmailDeliveryRecordFactory> */
    use HasFactory;

    protected $table = 'lab_email_deliveries';

    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
