<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdviceComment;
use App\Models\AdviceLike;
use App\Models\AdvicePost;
use App\Services\PortalNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdviceController extends Controller
{
    public function index()
    {
        $posts = AdvicePost::with(['user.room', 'comments.user', 'likes'])
            ->withCount(['comments', 'likes'])
            ->latest()
            ->paginate(10);

        $categories = ['Advice', 'Suggestion', 'Complaint', 'Security', 'Maintenance', 'Other'];

        return view('advice.index', compact('posts', 'categories'));
    }

    public function store(Request $request, PortalNotifier $notifier)
    {
        $validated = $request->validate([
            'category' => ['required', 'in:Advice,Suggestion,Complaint,Security,Maintenance,Other'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post = AdvicePost::create([
            'user_id' => Auth::id(),
            ...$validated,
        ]);

        ActivityLog::record('advice_published', Auth::user()->name." published: {$post->subject}");
        $notifier->notifyApprovedResidents(
            'New advice post',
            "{$post->subject} — by ".Auth::user()->name,
            route('advice.index')
        );

        return back()->with('success', 'Message published.');
    }

    public function comment(Request $request, AdvicePost $post, PortalNotifier $notifier)
    {
        $validated = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        AdviceComment::create([
            'advice_post_id' => $post->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        $notifier->notifyUser(
            $post->user,
            'New comment',
            Auth::user()->name.' commented on your post.',
            route('advice.index')
        );
        $notifier->notifyApprovedResidents(
            'New comment',
            Auth::user()->name." commented on \"{$post->subject}\"",
            route('advice.index')
        );

        return back()->with('success', 'Comment added.');
    }

    public function like(AdvicePost $post)
    {
        $existing = AdviceLike::where('advice_post_id', $post->id)->where('user_id', Auth::id())->first();
        if ($existing) {
            $existing->delete();

            return back();
        }

        AdviceLike::create(['advice_post_id' => $post->id, 'user_id' => Auth::id()]);

        return back();
    }

    public function destroy(AdvicePost $post)
    {
        if (! Auth::user()->isAdmin() && $post->user_id !== Auth::id()) {
            abort(403);
        }

        $post->delete();

        return back()->with('success', 'Post removed.');
    }
}