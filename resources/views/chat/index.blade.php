@extends('layouts.app')
@section('page-title', 'Residents & Chat')
@section('page-subtitle', 'Message anyone or join the Block L group')
@section('content')
<div class="chat-app card card-portal overflow-hidden">
    <div class="row g-0 chat-layout">
        <div class="col-md-4 col-lg-3 chat-sidebar border-end">
            <div class="p-3 border-bottom chat-side-head">
                <h2 class="h6 fw-bold mb-0">Conversations</h2>
            </div>
            <div class="chat-conv-list">
                @forelse($conversations as $conv)
                    @php $unread = (int) ($conv->unread_count ?? 0); @endphp
                    <a href="{{ route('chat.show', $conv) }}" class="chat-conv-item {{ $active && $active->id === $conv->id ? 'active' : '' }} {{ $unread ? 'has-unread' : '' }}">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="fw-semibold small text-truncate">{{ $conv->displayTitleFor($user) }}</div>
                            @if($unread > 0)
                                <span class="chat-unread-badge" title="{{ $unread }} unread">{{ $unread > 99 ? '99+' : $unread }}</span>
                            @endif
                        </div>
                        <div class="text-muted tiny">
                            @if($conv->isGroup())
                                <i class="bi bi-people-fill"></i> Group
                            @else
                                <i class="bi bi-person"></i> Direct
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="small text-muted p-3 mb-0">No chats yet.</p>
                @endforelse
            </div>
            <div class="p-3 border-top chat-directory">
                <div class="small fw-bold mb-2">Start private chat</div>
                @foreach($residents as $resident)
                    @php $dmUnread = (int) ($residentUnread[$resident->id] ?? 0); @endphp
                    <a href="{{ route('chat.direct', $resident) }}" class="d-flex align-items-center gap-2 text-decoration-none chat-resident-link mb-2 {{ $dmUnread ? 'has-unread' : '' }}">
                        <img src="{{ $resident->avatarUrl() }}" width="32" height="32" class="rounded-circle" loading="lazy" alt="">
                        <span class="small text-dark flex-grow-1 text-truncate">{{ $resident->name }}</span>
                        @if($dmUnread > 0)
                            <span class="chat-unread-badge">{{ $dmUnread > 99 ? '99+' : $dmUnread }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-8 col-lg-9 d-flex flex-column chat-main">
            @if($active)
                <div class="chat-header p-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold">{{ $active->displayTitleFor($user) }}</div>
                        <div id="chatTyping" class="chat-typing text-success small d-none"><span class="typing-dots"></span> <span id="chatTypingNames">typing</span>…</div>
                    </div>
                    <a href="{{ route('residents.index') }}" class="btn btn-sm btn-soft">All residents</a>
                </div>
                <div id="chatMessages" class="chat-messages flex-grow-1 p-3"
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
                        <div class="chat-bubble-row {{ $msg->user_id === $user->id ? 'mine' : '' }} {{ $isUnreadMsg ? 'chat-unread-msg' : '' }}" data-id="{{ $msg->id }}">
                            @if($msg->user_id !== $user->id)
                                <img src="{{ $msg->user->avatarUrl() }}" class="chat-avatar" loading="lazy" alt="">
                            @endif
                            <div class="chat-bubble">
                                @if($msg->user_id !== $user->id)
                                    <div class="chat-meta">{{ $msg->user->name }} · {{ $msg->created_at->format('M j, H:i') }}</div>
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
                        <textarea name="body" id="chatBody" class="form-control" rows="2" placeholder="Type a message…" required maxlength="2000"></textarea>
                        <button type="submit" class="btn btn-navy px-4"><i class="bi bi-send-fill"></i></button>
                    </div>
                    <div id="emojiHost"></div>
                </form>
            @else
                <div class="flex-grow-1 d-flex align-items-center justify-content-center text-muted p-5 chat-empty">
                    <div class="text-center">
                        <div class="chat-empty-icon mb-3"><i class="bi bi-chat-dots"></i></div>
                        <p class="mb-2">Pick a conversation or open the Block L group from the list.</p>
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
<script src="/js/chat.js?v=2"></script>
@endpush