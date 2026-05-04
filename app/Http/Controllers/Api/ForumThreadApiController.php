<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Forum\StoreForumThreadRequest;
use App\Models\ForumThread;
use Illuminate\Support\Str;

class ForumThreadApiController extends Controller
{
    public function index()
    {
        return response()->json(
            ForumThread::query()
                ->with(['user', 'comments.user'])
                ->withCount('comments')
                ->latest()
                ->paginate(20)
        );
    }

    public function show(ForumThread $forumThread)
    {
        $forumThread->load(['user', 'comments.user'])->loadCount('comments');

        return response()->json($forumThread);
    }

    public function store(StoreForumThreadRequest $request)
    {
        $data = $request->validated();

        $thread = ForumThread::create(array_merge($data, [
            'user_id' => $request->user()->id,
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(6)),
        ]));

        return response()->json($thread, 201);
    }
}
