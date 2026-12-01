<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nip',
        'subject',
        'position',
        'phone',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rayons(): HasMany
    {
        return $this->hasMany(Rayon::class, 'counselor_teacher_id');
    }

    public function guidances(): HasMany
    {
        return $this->hasMany(Guidance::class);
    }
}
