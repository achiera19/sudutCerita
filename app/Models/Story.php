<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Story extends Model
{
    protected $fillable = [
        'student_id',
        'counselor_id',
        'category_id',
        'title',
        'content',
        'is_anonymous',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(Counselor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(StoryCategory::class, 'category_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(StoryAttachment::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(StoryResponse::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(StoryFollowUp::class);
    }

    public function counselingSchedules(): HasMany
    {
        return $this->hasMany(CounselingSchedule::class);
    }
}
