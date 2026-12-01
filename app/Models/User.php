<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'phone', 'room_id', 'profile_picture',
    'role', 'approval_status', 'status_note', 'toilet_duty', 'approved_at', 'approved_by',
    'must_reset_password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'approved_at' => 'datetime',
            'must_reset_password' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function electricityPayments(): HasMany
    {
        return $this->hasMany(ElectricityPayment::class);
    }

    public function internetPayments(): HasMany
    {
        return $this->hasMany(InternetPayment::class);
    }

    public function advicePosts(): HasMany
    {
        return $this->hasMany(AdvicePost::class);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isApproved(): bool
    {
        return $this->isAdmin() || $this->approval_status === 'approved';
    }

    public function avatarUrl(): string
    {
        if ($this->profile_picture) {
            return asset('storage/'.$this->profile_picture);
        }

        $initial = urlencode(mb_substr($this->name, 0, 1));

        return "https://ui-avatars.com/api/?name={$initial}&background=1e3a5f&color=fff&size=128";
    }

    public function roomLabel(): string
    {
        return $this->room ? $this->room->label : '—';
    }

    public function displayName(): string
    {
        return $this->name;
    }

    public function nameWithRoomHint(): string
    {
        if (! $this->room) {
            return $this->name;
        }

        return "{$this->name} · {$this->room->label}";
    }
}
