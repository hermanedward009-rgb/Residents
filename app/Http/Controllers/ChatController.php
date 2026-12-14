<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $this->ensureGroupChatExists();

        $conversations = $this->conversationsFor($user);
        $residents = $this->chatableResidents();
        $residentUnread = $this->directUnreadByResidentId($conversations, $user->id);

        $group = $conversations->firstWhere('type', 'group');
        if ($group) {
            return redirect()->route('chat.show', $group);
        }

        $active = null;
        $messages = collect();
        $unreadBeforeOpen = null;

        return view('chat.index', compact('conversations', 'residents', 'residentUnread', 'active', 'messages', 'user', 'unreadBeforeOpen'));
    }

    public function show(ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless($this->userBelongsTo($conversation->id, $user->id), 403);

        $unreadBeforeOpen = DB::table('chat_conversation_user')
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->value('last_read_at');

        $conversation->participants()
            ->updateExistingPivot($user->id, ['last_read_at' => now()]);

        $messages = $conversation->messages()
            ->with('user')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->sortBy('id')
            ->values();

        $conversations = $this->conversationsFor($user);
        $residents = $this->chatableResidents();
        $residentUnread = $this->directUnreadByResidentId($conversations, $user->id);
        $active = $conversation->load(['participants.room']);
        $conversations->each(function (ChatConversation $conv) use ($conversation) {
            if ($conv->id === $conversation->id) {
                $conv->unread_count = 0;
            }
        });

        return view('chat.index', compact('conversations', 'residents', 'residentUnread', 'active', 'messages', 'user', 'unreadBeforeOpen'));
    }

    public function openDirect(User $resident)
    {
        $user = Auth::user();
        abort_if($resident->id === $user->id, 404);

        $canChat = $resident->isAdmin()
            || ($resident->role === 'resident' && $resident->approval_status === 'approved');

        abort_unless($canChat, 404);

        $conversation = ChatConversation::query()
            ->where('type', 'direct')
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->whereHas('participants', fn ($q) => $q->where('users.id', $resident->id))
            ->first();

        if (! $conversation) {
            $conversation = DB::transaction(function () use ($user, $resident) {
                $c = ChatConversation::create([
                    'type' => 'direct',
                    'created_by' => $user->id,
                ]);
                $c->participants()->attach([$user->id, $resident->id]);

                return $c;
            });
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function send(Request $request, ChatConversation $conversation, PortalNotifier $notifier)
    {
        $user = Auth::user();
        abort_unless($this->userBelongsTo($conversation->id, $user->id), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'user_id' => $user->id,
            'body' => $validated['body'],
        ]);

        $conversation->participants()
            ->updateExistingPivot($user->id, ['last_read_at' => now()]);

        $preview = Str::limit($validated['body'], 120);
        $chatUrl = route('chat.show', $conversation);

        $recipients = $conversation->participants()
            ->where('users.id', '!=', $user->id)
            ->get();

        foreach ($recipients as $recipient) {
            if ($conversation->type === 'direct') {
                $title = 'New message from '.$user->displayName();
            } else {
                $title = 'New group message from '.$user->displayName();
            }

            $notifier->notifyUser($recipient, $title, $preview, $chatUrl, 'chat');
        }

        Cache::forget($this->typingCacheKey($conversation->id, $user->id));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'avatar' => $user->avatarUrl(),
                    'created_at' => $message->created_at->toIso8601String(),
                    'mine' => true,
                ],
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function poll(Request $request, ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless($this->userBelongsTo($conversation->id, $user->id), 403);

        $afterId = (int) $request->query('after', 0);

        $messages = $conversation->messages()
            ->with('user')
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->orderBy('id')
            ->limit(40)
            ->get()
            ->map(fn (ChatMessage $m) => [
                'id' => $m->id,
                'body' => $m->body,
                'user_id' => $m->user_id,
                'user_name' => $m->user->name,
                'avatar' => $m->user->avatarUrl(),
                'created_at' => $m->created_at->toIso8601String(),
                'mine' => $m->user_id === $user->id,
            ]);

        $typing = $request->boolean('typing', true)
            ? $this->typingUsers($conversation->id, $user->id)
            : [];

        $conversation->participants()
            ->updateExistingPivot($user->id, ['last_read_at' => now()]);

        return response()->json([
            'messages' => $messages,
            'typing' => $typing,
        ]);
    }

    public function typing(Request $request, ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless($this->userBelongsTo($conversation->id, $user->id), 403);

        Cache::put(
            $this->typingCacheKey($conversation->id, $user->id),
            $user->name,
            now()->addSeconds(6)
        );

        return response()->json(['ok' => true]);
    }

    protected function conversationsFor(User $user)
    {
        $conversations = ChatConversation::query()
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->with(['participants.room'])
            ->withMax('messages as last_message_at', 'created_at')
            ->orderByDesc('last_message_at')
            ->get();

        $conversations->each(function (ChatConversation $conv) use ($user) {
            $conv->unread_count = $conv->unreadCountForUser($user->id);
        });

        return $conversations;
    }

    /**
     * @return array<int, int>
     */
    protected function directUnreadByResidentId($conversations, int $viewerId): array
    {
        $map = [];

        foreach ($conversations as $conv) {
            if ($conv->type !== 'direct') {
                continue;
            }

            $otherId = $conv->participants->firstWhere('id', '!=', $viewerId)?->id;
            if ($otherId) {
                $map[$otherId] = (int) ($conv->unread_count ?? 0);
            }
        }

        return $map;
    }

    protected function userBelongsTo(int $conversationId, int $userId): bool
    {
        // Avoid Cache::remember() with booleans — a cached `false` is treated as a hit forever.
        $cacheKey = "chat:member:{$conversationId}:{$userId}";
        $cached = Cache::get($cacheKey);

        if ($cached === 1 || $cached === '1') {
            return true;
        }

        $belongs = DB::table('chat_conversation_user')
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->exists();

        if ($belongs) {
            Cache::put($cacheKey, 1, now()->addMinutes(10));
        }

        return $belongs;
    }

    protected function typingCacheKey(int $conversationId, int $userId): string
    {
        return "chat:typing:{$conversationId}:{$userId}";
    }

    protected function participantIds(int $conversationId): array
    {
        return Cache::remember(
            "chat:participants:{$conversationId}",
            now()->addMinutes(5),
            fn () => DB::table('chat_conversation_user')
                ->where('conversation_id', $conversationId)
                ->pluck('user_id')
                ->all()
        );
    }

    protected function typingUsers(int $conversationId, int $exceptUserId): array
    {
        $names = [];

        foreach ($this->participantIds($conversationId) as $participantId) {
            if ((int) $participantId === $exceptUserId) {
                continue;
            }

            $name = Cache::get($this->typingCacheKey($conversationId, (int) $participantId));
            if ($name) {
                $names[] = $name;
            }
        }

        return $names;
    }

    protected function ensureGroupChatExists(): void
    {
        $group = ChatConversation::where('type', 'group')->first();

        if ($group) {
            $this->syncGroupParticipants($group);

            return;
        }

        DB::transaction(function () {
            $adminId = User::where('role', 'admin')->value('id');

            $group = ChatConversation::create([
                'type' => 'group',
                'name' => 'Block L — All residents',
                'created_by' => $adminId,
            ]);

            $this->syncGroupParticipants($group);

            $group->messages()->create([
                'user_id' => $adminId ?: Auth::id(),
                'body' => '👋 Welcome to the Block L group chat. Be respectful and keep discussions helpful.',
            ]);
        });
    }

    protected function syncGroupParticipants(ChatConversation $group): void
    {
        Cache::remember("chat:group-sync:{$group->id}", now()->addMinutes(2), function () use ($group) {
            $memberIds = User::query()
                ->where(function ($q) {
                    $q->where('role', 'admin')
                        ->orWhere(fn ($q2) => $q2->where('role', 'resident')->where('approval_status', 'approved'));
                })
                ->pluck('id');

            $existing = $group->participants()->pluck('users.id');
            $missing = $memberIds->diff($existing);

            if ($missing->isNotEmpty()) {
                $group->participants()->attach($missing->all());
                Cache::forget("chat:participants:{$group->id}");
            }

            return true;
        });
    }

    protected function chatableResidents()
    {
        return User::query()
            ->where('id', '!=', Auth::id())
            ->where(function ($q) {
                $q->where('role', 'admin')
                    ->orWhere(fn ($q2) => $q2->where('role', 'resident')->where('approval_status', 'approved'));
            })
            ->with('room')
            ->orderBy('name')
            ->get();
    }
}
