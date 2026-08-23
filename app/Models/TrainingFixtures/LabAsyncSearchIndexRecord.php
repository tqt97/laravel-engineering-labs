<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabAsyncSearchIndexRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabAsyncSearchIndexRecord extends Model { use HasFactory; protected $table='lab_async_search_index'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
