<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdvicePost extends Model
{
    protected $fillable = ['user_id', 'category', 'subject', 'body'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(AdviceComment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(AdviceLike::class);
    }

    public function likesCount(): int
    {
        return $this->likes()->count();
    }
}