<?php

namespace App\Models\Fixtures\Domains\Education;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Education\GradePublicationRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class GradePublicationRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_grade_publication';
    protected $guarded = [];
    protected static function newFactory(): Factory { return GradePublicationRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
