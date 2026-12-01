<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'counselor_teacher_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function counselorTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'counselor_teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
