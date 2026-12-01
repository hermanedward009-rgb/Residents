<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ChatConversation extends Model
{
    protected $fillable = ['type', 'name', 'created_by'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'chat_conversation_user',
            'conversation_id',
            'user_id',
        )
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id');
    }

    public function isGroup(): bool
    {
        return $this->type === 'group';
    }

    public function displayTitleFor(User $viewer): string
    {
        if ($this->isGroup()) {
            return $this->name ?: 'Block L group chat';
        }

        $other = $this->participants->firstWhere('id', '!=', $viewer->id);

        return $other?->nameWithRoomHint() ?? 'Direct message';
    }

    public function unreadCountForUser(int $userId): int
    {
        $lastRead = DB::table('chat_conversation_user')
            ->where('conversation_id', $this->id)
            ->where('user_id', $userId)
            ->value('last_read_at');

        return $this->messages()
            ->where('user_id', '!=', $userId)
            ->when($lastRead, fn ($q) => $q->where('created_at', '>', $lastRead))
            ->count();
    }
}
