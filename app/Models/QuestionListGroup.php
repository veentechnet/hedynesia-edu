<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class QuestionListGroup extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'question_list_group';

    protected $fillable = [
        'question_group_id',
        'question_list_id',
        'school_id',
    ];
}