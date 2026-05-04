<?php

namespace App\Http\Controllers;

use App\Http\Requests\Forum\StoreForumCommentRequest;
use App\Models\ForumThread;
use App\Models\ForumComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ForumCommentController extends Controller
{
    public function store(StoreForumCommentRequest $request, ForumThread $forumThread): RedirectResponse
    {
        $validated = $request->validated();

        $forumThread->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $forumThread->increment('reply_count');

        return redirect()->route('forum-threads.show', $forumThread)->with('status', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(ForumComment $forumComment): RedirectResponse
    {
        abort_unless($forumComment->user_id === Auth::id() || Auth::user()?->role === 'admin' || $forumComment->thread->user_id === Auth::id(), 403);

        $thread = $forumComment->thread;
        $forumComment->delete();
        $thread->decrement('reply_count');

        return redirect()->route('forum-threads.show', $thread)->with('status', 'Komentar dihapus.');
    }

    public function toggleVote(ForumComment $forumComment): RedirectResponse
    {
        $hasVote = $forumComment->votes()
            ->where('user_id', Auth::id())
            ->exists();

        if ($hasVote) {
            $forumComment->votes()
                ->where('user_id', Auth::id())
                ->delete();
            $forumComment->decrement('upvotes_count');
        } else {
            $forumComment->votes()->create([
                'user_id' => Auth::id(),
            ]);
            $forumComment->increment('upvotes_count');
        }

        return redirect()->route('forum-threads.show', $forumComment->thread)->with('status', 'Vote komentar diperbarui.');
    }
}
