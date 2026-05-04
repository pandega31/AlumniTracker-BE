<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Career Opportunities</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Job Referral</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Lowongan kerja yang diposting alumni dan siap dilamar mahasiswa.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">{{ $jobs->total() }} lowongan</span>
                @if (auth()->user()?->isAlumni())
                    <span class="badge badge-terra">Kelola posting</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-[14px] border border-[var(--border)] bg-[var(--navy)] px-6 py-5 text-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Quick Action</p>
                        <h3 class="mt-1 text-xl font-semibold">Temukan role, internship, atau proyek dari alumni.</h3>
                    </div>
                    <a href="#job-list" class="btn-brand bg-[var(--terra)] hover:brightness-95">Lihat semua lowongan</a>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
                @if (auth()->user()?->isAlumni())
                    <section class="min-w-0 self-start">
                        <div class="surface-card p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Post Lowongan</p>
                                    <h3 class="mt-1 text-lg font-semibold text-[var(--navy)]">Buat lowongan baru</h3>
                                    <p class="mt-1 text-sm text-[var(--muted)]">Publikasikan peluang kerja, internship, atau proyek untuk mahasiswa.</p>
                                </div>
                                <span class="badge badge-gold shrink-0">Alumni</span>
                            </div>

                            <form method="POST" action="{{ route('jobs.store') }}" class="mt-6 space-y-4">
                                @csrf

                                <div>
                                    <label for="title" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Judul Lowongan</label>
                                    <input id="title" name="title" type="text" value="{{ old('title') }}" required class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="Software Engineer Intern">
                                    @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <div>
                                    <label for="company" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Perusahaan</label>
                                    <input id="company" name="company" type="text" value="{{ old('company') }}" required class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="Nama perusahaan">
                                    @error('company')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="location" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Lokasi</label>
                                        <input id="location" name="location" type="text" value="{{ old('location') }}" class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="Jakarta / Remote">
                                        @error('location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="employment_type" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Tipe Kerja</label>
                                        <input id="employment_type" name="employment_type" type="text" value="{{ old('employment_type') }}" class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="Full-time / Internship / Contract">
                                        @error('employment_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="salary_range" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Range Gaji</label>
                                        <input id="salary_range" name="salary_range" type="text" value="{{ old('salary_range') }}" class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="5-7 juta">
                                        @error('salary_range')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="application_url" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Link Lamaran</label>
                                        <input id="application_url" name="application_url" type="url" value="{{ old('application_url') }}" class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="https://...">
                                        @error('application_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="description" class="block text-sm font-extrabold uppercase tracking-[0.16em] text-[var(--navy)]">Deskripsi</label>
                                    <textarea id="description" name="description" rows="6" required class="mt-1 block w-full rounded-[9px] border-[var(--border)] shadow-sm focus:border-[var(--terra)] focus:ring-[var(--terra)]" placeholder="Jelaskan tanggung jawab, kualifikasi, dan benefit.">{{ old('description') }}</textarea>
                                    @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="flex items-center justify-between rounded-[9px] bg-[var(--cream2)] px-4 py-3">
                                    <div>
                                        <p class="text-sm font-semibold text-[var(--navy)]">Langsung aktif</p>
                                        <p class="text-xs text-[var(--muted)]">Jika dicentang, lowongan tampil ke mahasiswa setelah dipublikasikan.</p>
                                    </div>
                                    <label class="inline-flex items-center gap-2 text-sm text-[var(--navy)]">
                                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-[var(--border)] text-[var(--terra)] focus:ring-[var(--terra)]">
                                        Aktif
                                    </label>
                                </div>

                                <button type="submit" class="inline-flex items-center rounded-[9px] bg-[var(--terra)] px-4 py-2 text-sm font-semibold text-white transition hover:brightness-95">
                                    Publikasikan Lowongan
                                </button>
                            </form>
                        </div>
                    </section>
                @endif

                <section class="min-w-0 space-y-4">
                    @if (auth()->user()?->isAlumni())
                        <div class="surface-card overflow-hidden">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--border)] px-6 py-5">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Lowongan Saya</p>
                                    <h3 class="mt-1 text-lg font-semibold text-[var(--navy)]">Postingan yang kamu kelola</h3>
                                </div>
                                <span class="badge badge-muted shrink-0">{{ $myJobs?->count() ?? 0 }} item</span>
                            </div>

                            <div class="space-y-3 p-6">
                                @forelse ($myJobs ?? collect() as $myJob)
                                    <div class="rounded-[14px] border border-[var(--border)] bg-[var(--cream)] p-4 shadow-sm">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                            <div class="min-w-0">
                                                <h4 class="truncate font-semibold text-[var(--navy)]">{{ $myJob->title }}</h4>
                                                <p class="text-sm text-[var(--muted)]">{{ $myJob->company }} • {{ $myJob->location ?? '-' }}</p>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                                <a href="{{ route('jobs.show', $myJob) }}" class="rounded-[9px] bg-[var(--cream2)] px-3 py-2 text-xs font-semibold text-[var(--navy)] transition hover:bg-white">Detail</a>
                                                <form method="POST" action="{{ route('jobs.destroy', $myJob) }}" onsubmit="return confirm('Hapus lowongan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-[9px] bg-[rgba(196,97,74,0.08)] px-3 py-2 text-xs font-semibold text-[var(--terra)] transition hover:bg-[rgba(196,97,74,0.14)]">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="rounded-xl bg-slate-50 p-3 text-sm text-slate-500">Belum ada lowongan yang kamu posting.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    @forelse ($jobs as $job)
                            <a href="{{ route('jobs.show', $job) }}" id="job-list" class="block rounded-[14px] bg-white p-6 shadow-sm ring-1 ring-[var(--border)] transition hover:-translate-y-0.5 hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                    <h3 class="text-lg font-semibold text-[var(--navy)]">{{ $job->title }}</h3>
                                    <p class="text-sm text-[var(--muted)]">{{ $job->company }} - {{ $job->location ?? '-' }}</p>
                                </div>
                                <span class="badge {{ $job->is_active ? 'badge-green' : 'badge-muted' }}">{{ $job->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <p class="mt-2 text-xs text-[var(--muted)]">{{ $job->employment_type ?? 'Employment type belum diisi' }}</p>
                        </a>
                    @empty
                        <div class="surface-card p-6">Belum ada lowongan kerja.</div>
                    @endforelse
                    <div class="pt-2">{{ $jobs->links() }}</div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
