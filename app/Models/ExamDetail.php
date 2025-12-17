<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExamDetail extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'exam_detail';

    protected $fillable = [
        'exam_id',
        'question_id',
        'school_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuestionList::class, 'question_id', 'id');
    }
}