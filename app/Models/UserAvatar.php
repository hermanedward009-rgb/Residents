<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAvatar extends Model
{
    protected $fillable = [
        'user_id',
        'mime_type',
        'data',
    ];

    /**
     * Raw image bytes for HTTP responses (handles base64 and legacy binary storage).
     */
    public function imageBytes(): string
    {
        $stored = $this->getAttributes()['data'] ?? null;
        if ($stored === null || $stored === '') {
            return '';
        }

        if (! is_string($stored)) {
            return '';
        }

        $decoded = base64_decode($stored, true);
        if ($decoded !== false && $decoded !== '' && preg_match('/^[A-Za-z0-9+\/]+=*$/', $stored)) {
            return $decoded;
        }

        return $stored;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
