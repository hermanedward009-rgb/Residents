<?php

namespace App\Models;

use App\Rules\AcceptableProfilePicture;
use App\Support\ProfilePhotoProcessor;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        $avatar = $this->relationLoaded('avatar') ? $this->avatar : $this->avatar()->first();
        if ($avatar !== null && $avatar->imageBytes() !== '') {
            return route('users.avatar', $this).'?v='.($avatar->updated_at?->getTimestamp() ?? time());
        }

        if ($this->profile_picture && Storage::disk('public')->exists($this->profile_picture)) {
            $version = Storage::disk('public')->lastModified($this->profile_picture);

            return asset('storage/'.$this->profile_picture).'?v='.$version;
        }

        $initial = urlencode(mb_substr($this->name, 0, 1));

        return "https://ui-avatars.com/api/?name={$initial}&background=1e3a5f&color=fff&size=128";
    }

    public function syncAvatarFromUpload(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw new \InvalidArgumentException(AcceptableProfilePicture::uploadErrorMessage($file));
        }

        $processed = app(ProfilePhotoProcessor::class)->process($file);

        if ($this->profile_picture) {
            try {
                Storage::disk('public')->delete($this->profile_picture);
            } catch (\Throwable) {
                //
            }
        }

        $path = sprintf('avatars/user-%d-%d.jpg', $this->id, now()->getTimestamp());
        $storedOnDisk = Storage::disk('public')->put($path, $processed['bytes']);
        if ($storedOnDisk === false) {
            throw new \InvalidArgumentException('Could not save your photo on the server. Try again.');
        }

        $this->persistAvatarInDatabase($processed['mime'], $processed['bytes']);
        $this->unsetRelation('avatar');

        $this->forceFill(['profile_picture' => $path])->save();
    }

    /**
     * @param  non-empty-string  $mime
     */
    private function persistAvatarInDatabase(string $mime, string $bytes): void
    {
        if (! Schema::hasTable('user_avatars')) {
            return;
        }

        try {
            $now = now();
            DB::table('user_avatars')->updateOrInsert(
                ['user_id' => $this->id],
                [
                    'mime_type' => $mime,
                    'data' => base64_encode($bytes),
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        } catch (\Throwable $e) {
            report($e);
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
