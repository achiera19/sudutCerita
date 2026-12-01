<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Counselor extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nip',
        'specialization',
        'assigned_grades',
        'phone',
        'is_available',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_grades' => 'array',
            'is_available' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class);
    }

    public function storyFollowUps(): HasMany
    {
        return $this->hasMany(StoryFollowUp::class);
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
