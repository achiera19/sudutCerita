<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nis',
        'grade_level',
        'major_id',
        'rayon_id',
        'phone',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    public function counselingSchedules(): HasMany
    {
        return $this->hasMany(CounselingSchedule::class);
    }

    public function guidances(): HasMany
    {
        return $this->hasMany(Guidance::class);
    }
}
