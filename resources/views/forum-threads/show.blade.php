<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Community Exchange</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Detail Thread</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Diskusi, vote komentar, dan tandai jawaban terbaik.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">{{ ucfirst($thread->category) }}</span>
                @if ($thread->is_pinned)
                    <span class="badge badge-gold">Pinned</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#33496f)] px-6 py-5 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Oleh {{ $thread->author->name }}</p>
                    <h3 class="mt-1 text-2xl font-semibold">{{ $thread->title }}</h3>
                </div>

                <div class="p-6">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="badge badge-muted">{{ ucfirst($thread->category) }}</span>
                    @if ($thread->is_pinned)
                        <span class="badge badge-gold">Pinned</span>
                    @endif
                </div>
                <div class="mt-4 rounded-[14px] bg-[var(--cream)] p-5 text-[var(--navy)]">{{ $thread->body }}</div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h4 class="text-lg font-semibold text-[var(--navy)]">Komentar</h4>
                <div class="mt-4 space-y-4">
                    @forelse ($comments as $comment)
                        <div class="rounded-[14px] bg-[var(--cream)] p-4 {{ $thread->best_answer_comment_id === $comment->id ? 'ring-2 ring-[rgba(5,150,105,0.28)]' : '' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-[var(--navy)]">{{ $comment->author->name }}</p>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($thread->best_answer_comment_id === $comment->id)
                                        <span class="badge badge-green">Jawaban Terbaik</span>
                                    @endif

                                    @if (auth()->id() === $thread->user_id || auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('forum-threads.best-answer', [$thread, $comment]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-[9px] border border-[var(--border)] bg-white px-2 py-1 text-xs font-semibold text-[var(--navy)] hover:bg-[var(--cream)]" type="submit">
                                                {{ $thread->best_answer_comment_id === $comment->id ? 'Batalkan' : 'Pilih Best Answer' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <p class="mt-2 text-[var(--navy)]">{{ $comment->body }}</p>

                            <div class="mt-3 flex items-center gap-3">
                                <form method="POST" action="{{ route('forum-comments.vote', $comment) }}">
                                    @csrf
                                    <button class="rounded-[9px] border border-[var(--border)] bg-white px-2 py-1 text-xs font-semibold text-[var(--navy)] hover:bg-[var(--cream)]" type="submit">
                                        👍 Upvote ({{ $comment->upvotes_count }})
                                    </button>
                                </form>

                                @if (auth()->id() === $comment->user_id || auth()->id() === $thread->user_id || auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('forum-comments.destroy', $comment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-[9px] border border-[rgba(196,97,74,0.2)] bg-[rgba(196,97,74,0.08)] px-2 py-1 text-xs font-semibold text-[var(--terra)] hover:bg-[rgba(196,97,74,0.14)]" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada komentar.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('forum-comments.store', $thread) }}" class="mt-6 space-y-3">
                    @csrf
                    <x-input-label for="body" :value="__('Tulis Balasan')" />
                    <textarea id="body" name="body" rows="4" class="block w-full rounded-[9px] border-[var(--border)]" required>{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" />
                    <x-primary-button class="bg-[var(--terra)] hover:bg-[var(--terra)]/90">Kirim Balasan</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
