<?php

namespace App\Models\Fixtures\Domains\Education;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Education\CourseEnrollmentRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class CourseEnrollmentRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_course_enrollment';
    protected $guarded = [];
    protected static function newFactory(): Factory { return CourseEnrollmentRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
