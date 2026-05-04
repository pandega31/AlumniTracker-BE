<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Messaging</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Chat</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Pilih user untuk mulai chat realtime.</p>
            </div>
            <span class="badge badge-muted">Realtime</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:px-8">
            <div class="surface-card p-6 sm:p-8">
                <div class="mb-4 rounded-[14px] bg-[var(--navy)] px-5 py-4 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Mulai Chat Baru</p>
                    <h3 class="mt-1 text-lg font-semibold">Pilih user untuk memulai percakapan.</h3>
                </div>

                <div class="space-y-3">
                    @foreach ($users as $user)
                        <a href="{{ route('chats.show', $user) }}" class="flex items-center justify-between rounded-xl border border-[var(--border)] bg-[var(--cream)] p-3 transition hover:border-[var(--terra)] hover:bg-white">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[var(--navy)]">{{ $user->name }}</p>
                                <p class="text-xs text-[var(--muted)]">{{ $user->email }}</p>
                            </div>
                            <span class="badge badge-muted shrink-0">Buka</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8">
                <div class="mb-4 rounded-[14px] bg-[var(--navy)] px-5 py-4 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Percakapan Terakhir</p>
                    <h3 class="mt-1 text-lg font-semibold">Riwayat pesan yang baru dibuka.</h3>
                </div>

                <div class="space-y-3">
                    @forelse ($conversations as $chat)
                        @php
                            $target = $chat->sender_id === auth()->id() ? $chat->receiver : $chat->sender;
                        @endphp
                        <a href="{{ route('chats.show', $target) }}" class="block rounded-xl border border-[var(--border)] bg-[var(--cream)] p-3 transition hover:border-[var(--terra)] hover:bg-white">
                            <p class="text-sm font-semibold text-[var(--navy)]">{{ $target->name }}</p>
                            <p class="mt-1 line-clamp-2 text-sm text-[var(--muted)]">{{ $chat->message }}</p>
                        </a>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada percakapan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
