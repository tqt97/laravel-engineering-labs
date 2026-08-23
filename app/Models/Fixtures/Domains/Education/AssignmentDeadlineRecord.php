<?php

namespace App\Models\Fixtures\Domains\Education;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Education\AssignmentDeadlineRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class AssignmentDeadlineRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_assignment_deadline';
    protected $guarded = [];
    protected static function newFactory(): Factory { return AssignmentDeadlineRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
