<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Exam extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'exam';

    protected $fillable = [
        'code',
        'score_minimum',
        'score_target',
        'question_group_id',
        'school_id',
    ];

    public function question_group(): BelongsTo
    {
        return $this->belongsTo(QuestionGroup::class, 'question_group_id', 'id');
    }
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
}