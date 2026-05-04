<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Ruang Alumni</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Dashboard Alumni</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Kelola jadwal mentoring, booking mahasiswa, dan lowongan dalam satu panel kerja.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-gold">Mentor Top Rated</span>
                <span class="badge badge-muted">Alumni</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--terra),#d5735f)] px-6 py-6 text-white sm:px-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Mentor Board</p>
                            <h3 class="mt-1 text-2xl font-semibold">Halo, {{ $user->name }}!</h3>
                            <p class="mt-2 max-w-2xl text-sm text-white/80">Pantau performa mentoring kamu dengan data live 6 bulan terakhir.</p>
                        </div>
                        <a href="{{ route('jobs.index') }}" class="btn-brand bg-[var(--navy)] hover:brightness-95">Post Lowongan</a>
                    </div>
                </div>

                <div class="grid gap-3 border-t border-[var(--border)] bg-white p-4 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('alumni.schedule.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Kelola Jadwal</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Atur slot mentoring yang masih tersedia.</p>
                    </a>
                    <a href="{{ route('jobs.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Post Lowongan</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Buka peluang kerja untuk mahasiswa.</p>
                    </a>
                    <a href="{{ route('alumni.webinars.create') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Buat Webinar</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Rancang sesi edukasi dan publikasi event.</p>
                    </a>
                    <a href="{{ route('alumni.statistics.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Statistik</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Cek performa mentoring dan lowongan aktif.</p>
                    </a>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">📅 Sesi Selesai</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['completed_sessions'] }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">⭐ Rating</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ number_format($stats['average_rating'], 1) }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">📩 Booking Baru</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['new_bookings'] }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">💼 Lowongan Aktif</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['active_jobs'] }}</p>
                </div>
            </div>

            <div class="grid gap-4 xl:grid-cols-12">
                <div class="surface-card p-5 xl:col-span-7">
                    @php
                        $maxChart = max(array_merge($trend['bookings'], $trend['ratings'], $trend['applicants'], [1]));
                    @endphp
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Tren Kinerja 6 Bulan</h4>
                        <span class="text-xs text-slate-500">Booking • Rating • Pelamar</span>
                    </div>
                    <div class="mt-4 overflow-x-auto">
                        <div class="min-w-[560px] space-y-3">
                            @foreach ($monthLabels as $index => $label)
                                @php
                                    $bookingsHeight = max(8, (int) (($trend['bookings'][$index] / $maxChart) * 84));
                                    $ratingsHeight = max(8, (int) (($trend['ratings'][$index] / $maxChart) * 84));
                                    $applicantsHeight = max(8, (int) (($trend['applicants'][$index] / $maxChart) * 84));
                                @endphp
                                <div class="grid grid-cols-[90px,1fr] items-end gap-3">
                                    <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
                                    <div class="flex items-end gap-2 rounded-xl bg-slate-50 px-3 py-2">
                                        <div class="flex items-end gap-2">
                                            <div class="w-3 rounded-t bg-orange-700" @style(['height: '.$bookingsHeight.'px']) title="Booking: {{ $trend['bookings'][$index] }}"></div>
                                            <div class="w-3 rounded-t bg-teal-500" @style(['height: '.$ratingsHeight.'px']) title="Rating: {{ $trend['ratings'][$index] }}"></div>
                                            <div class="w-3 rounded-t bg-blue-600" @style(['height: '.$applicantsHeight.'px']) title="Pelamar: {{ $trend['applicants'][$index] }}"></div>
                                        </div>
                                        <div class="ml-2 text-[11px] text-slate-500">
                                            <span>B: {{ $trend['bookings'][$index] }}</span>
                                            <span class="mx-1">•</span>
                                            <span>R: {{ $trend['ratings'][$index] }}</span>
                                            <span class="mx-1">•</span>
                                            <span>P: {{ $trend['applicants'][$index] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-5">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Permintaan Sesi</h4>
                        <a href="{{ route('bookings.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Lihat semua</a>
                    </div>
                    <div class="mt-3 space-y-3 text-sm">
                        @forelse ($incomingRequests as $booking)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $booking->mahasiswa?->name ?? 'Mahasiswa' }}</p>
                                    <p class="text-slate-500">{{ $booking->student_note ?: 'Permintaan sesi mentoring baru' }}</p>
                                </div>
                                <span class="rounded-full bg-teal-100 px-2 py-1 text-xs text-teal-700">{{ ucfirst($booking->status) }}</span>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada permintaan sesi baru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-6">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Jadwal Mendatang</h4>
                        <a href="{{ route('mentoring-sessions.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Kelola</a>
                    </div>
                    <div class="mt-3 space-y-3 text-sm">
                        @forelse ($upcomingSessions as $session)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $session->bookings->first()?->mahasiswa?->name ? 'Sesi dengan ' . $session->bookings->first()->mahasiswa->name : 'Sesi mentoring terbuka' }}</p>
                                    <p class="text-slate-500">{{ $session->tanggal?->isoFormat('D MMMM Y') ?? '-' }} • {{ $session->jam?->format('H:i') ?? '-' }} WIB</p>
                                </div>
                                <span class="rounded-full bg-orange-100 px-2 py-1 text-xs text-orange-700">{{ ucfirst($session->status) }}</span>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada sesi mendatang.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Lowongan Aktif</h4>
                        <a href="{{ route('jobs.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Kelola lowongan</a>
                    </div>
                    <div class="mt-3 space-y-2 text-sm text-slate-700">
                        @forelse ($activeJobs as $job)
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="font-semibold text-slate-900">{{ $job->title }}</p>
                                <p class="text-slate-500">{{ $job->company }} • {{ $job->location ?: 'Remote' }}</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada lowongan aktif.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-4">
                    <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Bulan Ini</h4>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700">
                        <li class="flex items-center justify-between rounded-xl bg-slate-50 p-3"><span>Booking masuk</span><span class="font-semibold">{{ $trend['bookings'][count($trend['bookings']) - 1] }}</span></li>
                        <li class="flex items-center justify-between rounded-xl bg-slate-50 p-3"><span>Ulasan masuk</span><span class="font-semibold">{{ $trend['ratings'][count($trend['ratings']) - 1] }}</span></li>
                        <li class="flex items-center justify-between rounded-xl bg-slate-50 p-3"><span>Pelamar kerja</span><span class="font-semibold text-orange-600">{{ $trend['applicants'][count($trend['applicants']) - 1] }}</span></li>
                    </ul>
                </div>

                <div class="surface-card p-5 xl:col-span-4">
                    <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Aktivitas</h4>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700">
                        <li class="rounded-xl bg-slate-50 p-3">Ricky S. meninggalkan ulasan bintang 5</li>
                        <li class="rounded-xl bg-slate-50 p-3">Raka D. apply lowongan SWE Intern</li>
                        <li class="rounded-xl bg-slate-50 p-3">Sesi dengan Nini F. selesai</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
