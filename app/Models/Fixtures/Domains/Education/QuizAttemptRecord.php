<?php

namespace App\Models\Fixtures\Domains\Education;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\Domains\Education\QuizAttemptRecordFactory;
use Illuminate\Database\Eloquent\Model;

final class QuizAttemptRecord extends Model
{
    use HasFactory;
    protected $table = 'lab_domain_quiz_attempt';
    protected $guarded = [];
    protected static function newFactory(): Factory { return QuizAttemptRecordFactory::new(); }
    protected function casts(): array { return ['context' => 'array', 'effective_at' => 'datetime']; }
}
