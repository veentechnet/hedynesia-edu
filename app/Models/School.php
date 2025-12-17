<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids;

    protected $table = 'schools';

    protected $fillable = [
        'name',
        'address',
        'phone_number',
        'email',
        'password',
        'admin_name',
        'token_email',
        'remember_token',
        'email_verified_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $guarded = [
        'id',
        'remember_token',
    ];

    public function teacher(): HasMany
    {
        return $this->hasMany(Teacher::class, 'school_id', 'id');
    }

    public function student(): HasMany
    {
        return $this->hasMany(Student::class, 'school_id', 'id');
    }
}