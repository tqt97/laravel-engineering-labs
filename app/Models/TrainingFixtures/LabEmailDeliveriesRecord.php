<?php

namespace App\Models\TrainingFixtures;

use Database\Factories\TrainingFixtures\LabEmailDeliveriesRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class LabEmailDeliveriesRecord extends Model
{
    /** @use HasFactory<LabEmailDeliveriesRecordFactory> */
    use HasFactory;

    protected $table = 'lab_email_deliveries';
    protected $guarded = [];

    protected function casts(): array
    {
        return [

        ];
    }
}
