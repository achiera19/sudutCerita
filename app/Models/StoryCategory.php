<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoryCategory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'urgency_level',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class, 'category_id');
    }
}
