<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Career Opportunities</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Detail Lowongan</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Informasi lengkap job referral.</p>
            </div>
            <span class="badge {{ $job->is_active ? 'badge-green' : 'badge-muted' }}">{{ $job->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#344a73)] px-6 py-5 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">{{ $job->company }}</p>
                    <h3 class="mt-1 text-2xl font-semibold">{{ $job->title }}</h3>
                    <p class="mt-2 text-sm text-white/80">{{ $job->location ?? 'Lokasi tidak disebutkan' }} • {{ $job->employment_type ?? 'Employment type belum diisi' }}</p>
                </div>

                <div class="p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[var(--muted)]">Diposting oleh {{ $job->alumni->name }}</p>
                    </div>
                    @if (auth()->user()?->id === $job->alumni_id || auth()->user()?->isAdmin())
                        <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center rounded-[9px] bg-[var(--terra)] px-4 py-2 text-sm font-semibold text-white transition hover:brightness-95">Edit Lowongan</a>
                    @endif
                </div>
                <div class="mt-4 rounded-[14px] bg-[var(--cream)] p-5 text-[var(--navy)]">{{ $job->description }}</div>

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-[14px] bg-[var(--cream)] p-4">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[var(--muted)]">Salary Range</p>
                        <p class="mt-2 text-sm font-semibold text-[var(--navy)]">{{ $job->salary_range ?? '-' }}</p>
                    </div>
                    <div class="rounded-[14px] bg-[var(--cream)] p-4">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-[var(--muted)]">Application URL</p>
                        <p class="mt-2 break-words text-sm font-semibold text-[var(--navy)]">{{ $job->application_url ?? '-' }}</p>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
