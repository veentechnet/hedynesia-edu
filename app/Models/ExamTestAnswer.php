<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExamTestAnswer extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'exam_test_answer';

    protected $fillable = [
        'is_correct',
        'score',
        'answer',
        'exam_id',
        'exam_test_id',
        'question_id',
        'student_id',
        'school_id',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }
    public function exam_test(): BelongsTo
    {
        return $this->belongsTo(ExamTest::class, 'exam_test_id', 'id');
    }
    public function question(): BelongsTo
    {
        return $this->belongsTo(QuestionList::class, 'question_id', 'id');
    }
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
}