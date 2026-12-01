<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'identifier',
        'email',
        'password',
        'role',
        'registration_token_id',
        'avatar',
        'status',
        'approved_by',
        'rejection_reason',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ── Role Helpers ──

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isTeacher(): bool
    {
        return in_array($this->role, ['teacher', 'rayon']);
    }

    public function isRayon(): bool
    {
        return $this->role === 'rayon';
    }

    public function isTeacherGeneral(): bool
    {
        return $this->role === 'teacher';
    }

    public function isCounselor(): bool
    {
        return $this->role === 'counselor';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // ── Relationships ──

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function counselor(): HasOne
    {
        return $this->hasOne(Counselor::class);
    }

    public function registrationToken(): BelongsTo
    {
        return $this->belongsTo(RegistrationToken::class);
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    public function storyResponses(): HasMany
    {
        return $this->hasMany(StoryResponse::class, 'sender_id');
    }

    public function createdTokens(): HasMany
    {
        return $this->hasMany(RegistrationToken::class, 'created_by');
    }

    public function updatedSettings(): HasMany
    {
        return $this->hasMany(Setting::class, 'updated_by');
    }
}
