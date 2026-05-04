<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Community Exchange</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Forum Diskusi</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Diskusi komunitas dengan filter kategori, hot thread, dan pinned topic.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">{{ $threads->total() }} thread</span>
                <span class="badge badge-gold">Hot 24 Jam</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="surface-card overflow-hidden">
                <div class="bg-[var(--navy)] px-6 py-5 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Start Conversation</p>
                    <h3 class="mt-1 text-xl font-semibold">Buat diskusi baru</h3>
                </div>
                <div class="p-6">
                <form method="POST" action="{{ route('forum-threads.store') }}" class="grid gap-4 md:grid-cols-2">
                    @csrf
                    <div class="md:col-span-2">
                        <x-input-label for="title" :value="__('Judul Thread')" />
                        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="category" :value="__('Kategori')" />
                        <select id="category" name="category" class="mt-1 block w-full rounded-xl border-slate-300" required>
                            @foreach ($categoryOptions as $option)
                                <option value="{{ $option }}" @selected(old('category', 'umum') === $option)>{{ ucfirst($option) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-1" />
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="body" :value="__('Isi Thread')" />
                        <textarea id="body" name="body" rows="4" class="mt-1 block w-full rounded-xl border-slate-300" required>{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-1" />
                    </div>
                    <div class="md:col-span-2">
                        <x-primary-button>Publish Thread</x-primary-button>
                    </div>
                </form>
                </div>
            </section>

            <section class="surface-card p-6">
                <form method="GET" class="grid gap-3 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <x-input-label for="search" :value="__('Search')" />
                        <x-text-input id="search" name="search" class="mt-1 block w-full" :value="request('search')" placeholder="Cari judul atau isi thread" />
                    </div>
                    <div>
                        <x-input-label for="category_filter" :value="__('Kategori')" />
                        <select id="category_filter" name="category" class="mt-1 block w-full rounded-xl border-slate-300">
                            <option value="">Semua</option>
                            @foreach ($categoryOptions as $option)
                                <option value="{{ $option }}" @selected(request('category') === $option)>
                                    {{ ucfirst($option) }} ({{ $categories[$option] ?? 0 }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="hot" value="1" class="rounded border-slate-300 text-teal-600" @checked(request()->boolean('hot'))>
                            Hot 24 Jam
                        </label>
                        <x-secondary-button type="submit">Filter</x-secondary-button>
                    </div>
                </form>
            </section>

            <div class="space-y-4">
                @forelse ($threads as $thread)
                    <div class="rounded-[14px] bg-white p-6 shadow-sm ring-1 ring-[var(--border)]">
                        <div class="flex items-start justify-between gap-3">
                            <a href="{{ route('forum-threads.show', $thread) }}" class="block">
                                <h3 class="text-lg font-semibold text-[var(--navy)]">{{ $thread->title }}</h3>
                                <p class="mt-1 text-sm text-[var(--muted)]">Oleh {{ $thread->author->name }} • {{ $thread->comments_count }} komentar</p>
                                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                                    <span class="badge badge-muted">{{ ucfirst($thread->category) }}</span>
                                    @if ($thread->is_pinned)
                                        <span class="badge badge-gold">Pinned</span>
                                    @endif
                                    @if (($thread->recent_comments_count ?? 0) > 0)
                                        <span class="badge badge-terra">Hot</span>
                                    @endif
                                </div>
                            </a>

                            @if (auth()->user()->isAdmin() || auth()->user()->isAlumni())
                                <form method="POST" action="{{ route('forum-threads.pin', $thread) }}">
                                    @csrf
                                    <button class="rounded-[9px] border border-[var(--border)] bg-[var(--cream2)] px-3 py-1 text-xs font-semibold text-[var(--navy)] hover:bg-white" type="submit">
                                        {{ $thread->is_pinned ? 'Unpin' : 'Pin' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="surface-card p-6">Belum ada thread forum.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $threads->withQueryString()->links() }}</div>
        </div>
    </div>
</x-app-layout>
