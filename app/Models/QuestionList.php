<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class QuestionList extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'question_list';

    protected $fillable = [
        'code',
        'question',
        'answer_a',
        'answer_b',
        'answer_c',
        'answer_d',
        'answer_e',
        'answer_essay',
        'answer_right',
        'default_score',
        'type',
        'school_id',
        'study_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }

    public function study(): BelongsTo
    {
        return $this->belongsTo(Study::class, 'study_id', 'id');
    }

    public function question_group(): BelongsToMany
    {
        return $this->belongsToMany(QuestionGroup::class, 'question_list_group');
    }
}