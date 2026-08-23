<?php
namespace App\Models\TrainingFixtures;
use Database\Factories\TrainingFixtures\LabBulkDeleteUndoRecordFactory; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;
final class LabBulkDeleteUndoRecord extends Model { use HasFactory; protected $table='lab_bulk_delete_undo'; protected $guarded=[]; protected function casts(): array { return [
            'payload' => 'array',
            'expires_at' => 'datetime',
        ]; } }
