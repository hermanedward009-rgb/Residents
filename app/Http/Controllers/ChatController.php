<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $this->ensureGroupChatExists();

        $conversations = ChatConversation::query()
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->with(['participants.room', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->withMax('messages as last_message_at', 'created_at')
            ->orderByDesc('last_message_at')
            ->get();

        $residents = $this->chatableResidentsQuery()->get();

        $group = $conversations->firstWhere('type', 'group');
        if ($group) {
            return redirect()->route('chat.show', $group);
        }

        $active = null;
        $messages = collect();

        return view('chat.index', compact('conversations', 'residents', 'active', 'messages', 'user'));
    }

    public function show(ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless(
            $conversation->participants()->where('users.id', $user->id)->exists(),
            403
        );

        $conversation->participants()
            ->updateExistingPivot($user->id, ['last_read_at' => now()]);

        $messages = $conversation->messages()->with('user')->orderBy('id')->take(80)->get();

        $conversations = ChatConversation::query()
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->with(['participants.room', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->withMax('messages as last_message_at', 'created_at')
            ->orderByDesc('last_message_at')
            ->get();

        $residents = $this->chatableResidentsQuery()->get();

        $active = $conversation->load('participants.room');

        return view('chat.index', compact('conversations', 'residents', 'active', 'messages', 'user'));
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

    public function send(Request $request, ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless(
            $conversation->participants()->where('users.id', $user->id)->exists(),
            403
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'user_id' => $user->id,
            'body' => $validated['body'],
        ]);

        $conversation->participants()
            ->updateExistingPivot($user->id, ['last_read_at' => now()]);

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
        abort_unless(
            $conversation->participants()->where('users.id', $user->id)->exists(),
            403
        );

        $afterId = (int) $request->query('after', 0);

        $messages = $conversation->messages()
            ->with('user')
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->orderBy('id')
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

        $typing = $this->typingUsers($conversation->id, $user->id);

        return response()->json([
            'messages' => $messages,
            'typing' => $typing,
        ]);
    }

    public function typing(Request $request, ChatConversation $conversation)
    {
        $user = Auth::user();
        abort_unless(
            $conversation->participants()->where('users.id', $user->id)->exists(),
            403
        );

        Cache::put(
            $this->typingCacheKey($conversation->id, $user->id),
            $user->name,
            now()->addSeconds(8)
        );

        return response()->json(['ok' => true]);
    }

    protected function typingCacheKey(int $conversationId, int $userId): string
    {
        return "chat:typing:{$conversationId}:{$userId}";
    }

    protected function typingUsers(int $conversationId, int $exceptUserId): array
    {
        $conversation = ChatConversation::with('participants')->findOrFail($conversationId);
        $names = [];

        foreach ($conversation->participants as $participant) {
            if ($participant->id === $exceptUserId) {
                continue;
            }

            $name = Cache::get($this->typingCacheKey($conversationId, $participant->id));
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
        }
    }

    protected function chatableResidentsQuery()
    {
        return User::query()
            ->where('id', '!=', Auth::id())
            ->where(function ($q) {
                $q->where('role', 'admin')
                    ->orWhere(fn ($q2) => $q2->where('role', 'resident')->where('approval_status', 'approved'));
            })
            ->with('room')
            ->orderBy('name');
    }
}