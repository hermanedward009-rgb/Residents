@extends('layouts.app')
@section('page-title', 'Residents & Chat')
@section('page-subtitle', 'Block L community messages')
@section('content')
<div class="chat-hub card card-portal overflow-hidden">
    <div class="chat-hub-tabs border-bottom px-2 px-md-3 pt-2">
        <div class="btn-group chat-hub-tab-group" role="tablist" aria-label="Chat sections">
            <button type="button" class="btn btn-sm chat-hub-tab active" data-chat-panel="conversations" role="tab">Conversations</button>
            <button type="button" class="btn btn-sm chat-hub-tab" data-chat-panel="people" role="tab">People</button>
        </div>
    </div>
    <div class="row g-0 chat-layout chat-layout-v2">
        <div class="col-lg-4 chat-hub-side border-end">
            <div class="chat-panel" data-chat-panel-content="conversations">
                <div class="p-3 chat-side-head border-bottom">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-chat-left-text me-1"></i> Your chats</h2>
                </div>
                <div class="chat-conv-list-v2">
                    @forelse($conversations as $conv)
                        @php $unread = (int) ($conv->unread_count ?? 0); @endphp
                        <a href="{{ route('chat.show', $conv) }}" class="chat-thread-card {{ $active && $active->id === $conv->id ? 'active' : '' }} {{ $unread ? 'has-unread' : '' }}">
                            <div class="chat-thread-avatar" aria-hidden="true">
                                @if($conv->isGroup())
                                    <i class="bi bi-people-fill"></i>
                                @else
                                    <i class="bi bi-person-fill"></i>
                                @endif
                            </div>
                            <div class="chat-thread-body">
                                <div class="chat-thread-title">{{ $conv->displayTitleFor($user) }}</div>
                                <div class="chat-thread-meta">{{ $conv->isGroup() ? 'Group chat' : 'Direct message' }}</div>
                            </div>
                            @if($unread > 0)
                                <span class="chat-unread-badge">{{ $unread > 99 ? '99+' : $unread }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="small text-muted p-3 mb-0">No chats yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="chat-panel d-none" data-chat-panel-content="people">
                <div class="p-3 chat-side-head border-bottom">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-lines-fill me-1"></i> Message a resident</h2>
                </div>
                <div class="chat-people-list p-2">
                    @foreach($residents as $resident)
                        @php $dmUnread = (int) ($residentUnread[$resident->id] ?? 0); @endphp
                        <a href="{{ route('chat.direct', $resident) }}" class="chat-person-row {{ $dmUnread ? 'has-unread' : '' }}">
                            <img src="{{ $resident->avatarUrl() }}" width="44" height="44" class="chat-person-photo" loading="lazy" alt="">
                            <div class="chat-person-info">
                                <div class="chat-person-name">{{ $resident->name }}</div>
                                <div class="chat-person-room">{{ $resident->roomLabel() }}</div>
                            </div>
                            @if($dmUnread > 0)
                                <span class="chat-unread-badge">{{ $dmUnread > 99 ? '99+' : $dmUnread }}</span>
                            @else
                                <i class="bi bi-chevron-right text-muted small"></i>
                            @endif
                        </a>
                    @endforeach
                </div>
                <div class="p-3 border-top">
                    <a href="{{ route('residents.index') }}" class="btn btn-outline-secondary btn-sm w-100">Browse all residents</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8 d-flex flex-column chat-main chat-main-v2">
            @if($active)
                <div class="chat-header p-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-bold">{{ $active->displayTitleFor($user) }}</div>
                        <div id="chatTyping" class="chat-typing text-success small d-none"><span class="typing-dots"></span> <span id="chatTypingNames">typing</span>…</div>
                    </div>
                    <a href="{{ route('residents.index') }}" class="btn btn-sm btn-soft shrink-0">Directory</a>
                </div>
                <div id="chatMessages" class="chat-messages chat-messages-v2 flex-grow-1 p-3"
                     data-poll="{{ route('chat.poll', $active) }}"
                     data-typing="{{ route('chat.typing', $active) }}"
                     data-last="{{ $messages->last()?->id ?? 0 }}">
                    @php $newDividerShown = false; @endphp
                    @foreach($messages as $msg)
                        @php
                            $isUnreadMsg = $msg->user_id !== $user->id
                                && (! $unreadBeforeOpen || $msg->created_at > $unreadBeforeOpen);
                        @endphp
                        @if($isUnreadMsg && ! $newDividerShown)
                            @php $newDividerShown = true; @endphp
                            <div class="chat-new-divider" role="status"><span>New messages</span></div>
                        @endif
                        <div class="chat-message-stack {{ $msg->user_id === $user->id ? 'mine' : '' }} {{ $isUnreadMsg ? 'chat-unread-msg' : '' }}" data-id="{{ $msg->id }}">
                            @if($msg->user_id !== $user->id)
                                <img src="{{ $msg->user->avatarUrl() }}" class="chat-avatar chat-avatar-v2" loading="lazy" alt="">
                            @endif
                            <div class="chat-bubble chat-bubble-v2">
                                @if($msg->user_id !== $user->id)
                                    <div class="chat-meta-v2">{{ $msg->user->name }} · {{ $msg->created_at->format('M j, H:i') }}</div>
                                @else
                                    <div class="chat-meta-v2 align-self-end">{{ $msg->created_at->format('M j, H:i') }}</div>
                                @endif
                                <div class="chat-text">{!! nl2br(e($msg->body)) !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <form id="chatForm" class="chat-composer p-3 border-top" method="POST" action="{{ route('chat.send', $active) }}" data-ajax="1">
                    @csrf
                    <div class="d-flex gap-2 align-items-end">
                        <button type="button" class="btn btn-light chat-emoji-btn" id="emojiBtn" title="Emoji"><i class="bi bi-emoji-smile"></i></button>
                        <textarea name="body" id="chatBody" class="form-control" rows="2" placeholder="Write a message…" required maxlength="2000"></textarea>
                        <button type="submit" class="btn btn-navy px-4"><i class="bi bi-send-fill"></i></button>
                    </div>
                    <div id="emojiHost"></div>
                </form>
            @else
                <div class="flex-grow-1 d-flex align-items-center justify-content-center text-muted p-5 chat-empty">
                    <div class="text-center">
                        <div class="chat-empty-icon mb-3">💬</div>
                        <p class="mb-2 fw-semibold text-dark">Choose a chat or a person to message</p>
                        <p class="small mb-3">Use <strong>People</strong> for private chats or open the Block L group.</p>
                        @php $group = $conversations->firstWhere('type', 'group'); @endphp
                        @if($group)
                            <a href="{{ route('chat.show', $group) }}" class="btn btn-navy">Open group chat</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('[data-chat-panel]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.chatPanel;
        document.querySelectorAll('[data-chat-panel]').forEach((b) => b.classList.toggle('active', b === btn));
        document.querySelectorAll('[data-chat-panel-content]').forEach((panel) => {
            panel.classList.toggle('d-none', panel.dataset.chatPanelContent !== target);
        });
    });
});
</script>
<script src="/js/chat.js?v=3"></script>
@endpush