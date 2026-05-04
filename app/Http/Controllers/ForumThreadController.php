<?php

namespace App\Http\Controllers;

use App\Http\Requests\Forum\StoreForumThreadRequest;
use App\Http\Requests\Forum\UpdateForumThreadRequest;
use App\Models\ForumComment;
use App\Models\ForumThread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ForumThreadController extends Controller
{
    public function index(Request $request): View
    {
        $threads = ForumThread::query()
            ->with(['author'])
            ->withCount([
                'comments',
                'comments as recent_comments_count' => function ($query): void {
                    $query->where('created_at', '>=', now()->subDay());
                },
            ])
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->when($request->string('category')->toString(), function ($query, string $category): void {
                $query->where('category', $category);
            })
            ->when($request->boolean('hot'), function ($query): void {
                $query->having('recent_comments_count', '>', 0)
                    ->orderByDesc('recent_comments_count');
            })
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10);

        $categories = ForumThread::query()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('forum-threads.index', [
            'threads' => $threads,
            'categories' => $categories,
            'categoryOptions' => ForumThread::CATEGORIES,
        ]);
    }

    public function show(ForumThread $forumThread): View
    {
        $forumThread->load([
            'author',
            'bestAnswer',
            'comments' => function ($query): void {
                $query->with(['author', 'votes'])
                    ->withCount('votes')
                    ->latest();
            },
        ]);

        $comments = $forumThread->comments->sortByDesc(function ($comment) use ($forumThread): bool {
            return $forumThread->best_answer_comment_id === $comment->id;
        });

        return view('forum-threads.show', [
            'thread' => $forumThread,
            'comments' => $comments,
        ]);
    }

    public function store(StoreForumThreadRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ForumThread::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::random(6),
            'body' => $validated['body'],
            'category' => $validated['category'],
        ]);

        return redirect()->route('forum-threads.index')->with('status', 'Thread forum berhasil dibuat.');
    }

    public function update(UpdateForumThreadRequest $request, ForumThread $forumThread): RedirectResponse
    {
        abort_unless($forumThread->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validated();

        $forumThread->update($validated);

        return redirect()->route('forum-threads.show', $forumThread)->with('status', 'Thread forum diperbarui.');
    }

    public function destroy(ForumThread $forumThread): RedirectResponse
    {
        abort_unless($forumThread->user_id === Auth::id() || Auth::user()?->role === 'admin', 403);

        $forumThread->delete();

        return redirect()->route('forum-threads.index')->with('status', 'Thread forum dihapus.');
    }

    public function togglePin(Request $request, ForumThread $forumThread): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isAlumni(), 403);

        $forumThread->update([
            'is_pinned' => ! $forumThread->is_pinned,
        ]);

        return redirect()->route('forum-threads.index')->with('status', 'Status pinned thread diperbarui.');
    }

    public function markBestAnswer(Request $request, ForumThread $forumThread, ForumComment $forumComment): RedirectResponse
    {
        abort_unless($request->user()->id === $forumThread->user_id || $request->user()->isAdmin(), 403);
        abort_unless($forumComment->thread_id === $forumThread->id, 404);

        $forumThread->update([
            'best_answer_comment_id' => $forumThread->best_answer_comment_id === $forumComment->id ? null : $forumComment->id,
        ]);

        return redirect()->route('forum-threads.show', $forumThread)->with('status', 'Jawaban terbaik diperbarui.');
    }
}
