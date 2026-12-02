<?php

namespace App\Models;

use App\Rules\AcceptableProfilePicture;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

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

    public function avatar(): HasOne
    {
        return $this->hasOne(UserAvatar::class);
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
        if ($this->avatar) {
            return route('users.avatar', $this);
        }

        if ($this->profile_picture && Storage::disk('public')->exists($this->profile_picture)) {
            return asset('storage/'.$this->profile_picture);
        }

        $initial = urlencode(mb_substr($this->name, 0, 1));

        return "https://ui-avatars.com/api/?name={$initial}&background=1e3a5f&color=fff&size=128";
    }

    public function syncAvatarFromUpload(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw new \InvalidArgumentException(AcceptableProfilePicture::uploadErrorMessage($file));
        }

        $contents = $file->getContent();
        if ($contents === '' && is_string($path = $file->getRealPath() ?: $file->getPathname())) {
            $contents = (string) @file_get_contents($path);
        }

        if ($contents === '') {
            throw new \InvalidArgumentException('The uploaded profile picture is empty.');
        }

        if (! AcceptableProfilePicture::looksLikeImage($file)) {
            throw new \InvalidArgumentException('That file does not look like an image.');
        }

        $mime = $file->getMimeType();
        if (! is_string($mime) || $mime === '' || $mime === 'application/octet-stream') {
            $mime = match (strtolower($file->getClientOriginalExtension())) {
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };
        }

        $this->avatar()->updateOrCreate(
            ['user_id' => $this->id],
            [
                'mime_type' => $mime,
                'data' => base64_encode($contents),
            ]
        );

        if ($this->profile_picture) {
            Storage::disk('public')->delete($this->profile_picture);
            $this->forceFill(['profile_picture' => null])->saveQuietly();
        }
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
