<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Learning Events</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Webinar</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Featured live, webinar mendatang, dan rekaman dalam satu halaman.</p>
            </div>
            <span class="badge badge-blue">{{ $upcoming->count() }} mendatang</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#2d406a)] px-6 py-5 text-white">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Featured Live</p>
                            <h3 class="mt-1 text-xl font-semibold">Webinar unggulan minggu ini</h3>
                        </div>
                        @if (auth()->user()->isAlumni())
                            <a href="{{ route('alumni.webinars.create') }}" class="btn-brand bg-[var(--terra)] hover:brightness-95">Buat Webinar</a>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-[var(--navy)]">Sedang Live</h3>
                </div>

                @if ($featuredLive)
                    <a href="{{ route('webinars.show', $featuredLive) }}" class="mt-4 block rounded-[14px] bg-[var(--cream)] p-5 text-[var(--navy)] ring-1 ring-[var(--border)] transition hover:-translate-y-0.5 hover:shadow-md">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Sedang Live</p>
                        <h4 class="mt-2 text-xl font-semibold">{{ $featuredLive->title }}</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">{{ $featuredLive->creator->name }} • {{ $featuredLive->starts_at->format('d M Y H:i') }}</p>
                        <p class="mt-2 text-sm text-[var(--navy)] line-clamp-2">{{ $featuredLive->description }}</p>
                    </a>
                @else
                    <p class="mt-3 text-sm text-[var(--muted)]">Belum ada webinar yang sedang live.</p>
                @endif
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="surface-card p-6">
                    <h3 class="text-base font-semibold text-[var(--navy)]">Mendatang</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($upcoming as $webinar)
                            <a href="{{ route('webinars.show', $webinar) }}" class="block rounded-[14px] bg-[var(--cream)] p-4 ring-1 ring-[var(--border)] transition hover:bg-white">
                                <p class="font-semibold text-[var(--navy)]">{{ $webinar->title }}</p>
                                <p class="text-sm text-[var(--muted)]">{{ $webinar->starts_at->format('d M Y H:i') }} • {{ $webinar->registrations_count }} peserta</p>
                            </a>
                        @empty
                            <p class="text-sm text-[var(--muted)]">Tidak ada webinar mendatang.</p>
                        @endforelse
                    </div>
                </section>

                <section class="surface-card p-6">
                    <h3 class="text-base font-semibold text-[var(--navy)]">Rekaman</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($recorded as $webinar)
                            <a href="{{ route('webinars.show', $webinar) }}" class="block rounded-[14px] bg-[var(--cream)] p-4 ring-1 ring-[var(--border)] transition hover:bg-white">
                                <p class="font-semibold text-[var(--navy)]">{{ $webinar->title }}</p>
                                <p class="text-sm text-[var(--muted)]">Host: {{ $webinar->creator->name }}</p>
                                <span class="badge badge-gold mt-2">Rekaman</span>
                            </a>
                        @empty
                            <p class="text-sm text-[var(--muted)]">Belum ada rekaman webinar.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
