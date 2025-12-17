<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class QuestionGroup extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'question_group';

    protected $fillable = [
        'title',
        'code',
        'description',
        'school_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }

    public function question_list(): BelongsToMany
    {
        return $this->belongsToMany(QuestionList::class, 'question_list_group');
    }
}