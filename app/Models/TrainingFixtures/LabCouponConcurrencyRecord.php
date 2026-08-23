<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabCouponConcurrencyRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabCouponConcurrencyRecord extends Model { use HasFactory; protected $table='lab_coupon_concurrency'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
