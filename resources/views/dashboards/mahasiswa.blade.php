<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Ruang Mahasiswa</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Dashboard Mahasiswa</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Cari mentor, kelola sesi, dan pantau progres kariermu dalam satu tampilan.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">Mahasiswa</span>
                <span class="badge badge-blue">{{ $stats['job_applications'] }} lamaran</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#31456f)] px-6 py-6 text-white sm:px-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Good Morning</p>
                            <h3 class="mt-1 text-2xl font-semibold">Selamat datang, {{ $user->name }}!</h3>
                            <p class="mt-2 max-w-2xl text-sm text-white/80">Pantau ritme belajarmu dari data real aktivitas mentoring, webinar, dan forum.</p>
                        </div>
                        <a href="{{ route('mentors.index') }}" class="btn-brand bg-[var(--terra)] hover:brightness-95">Cari Mentor</a>
                    </div>
                </div>

                <div class="grid gap-3 border-t border-[var(--border)] bg-white p-4 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('mentors.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Cari Mentor</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Lihat mentor yang paling cocok untuk target kariermu.</p>
                    </a>
                    <a href="{{ route('bookings.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Jadwal Sesi</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Pantau sesi aktif dan booking yang akan datang.</p>
                    </a>
                    <a href="{{ route('jobs.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Job Referral</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Jelajahi lowongan dari alumni dan cocokkan minatmu.</p>
                    </a>
                    <a href="{{ route('forum-threads.index') }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Quick Action</p>
                        <h4 class="mt-2 text-lg font-semibold text-[var(--navy)]">Forum</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Ikut diskusi dan cari jawaban dari alumni dan mahasiswa lain.</p>
                    </a>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">⭐ Rating Diberikan</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['ratings_given'] }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">📅 Sesi Aktif</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['active_sessions'] }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">💬 Kontribusi Forum</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['forum_contributions'] }}</p>
                </div>
                <div class="rounded-[14px] border border-[var(--border)] bg-white px-4 py-3 shadow-sm">
                    <p class="text-xs font-semibold text-[var(--muted)]">🎯 Lamaran</p>
                    <p class="mt-1 text-xl font-semibold text-[var(--navy)]">{{ $stats['job_applications'] }}</p>
                </div>
            </div>

            <div class="grid gap-4 xl:grid-cols-12">
                <div class="surface-card p-5 xl:col-span-7">
                    @php
                        $maxChart = max(array_merge($trend['bookings'], $trend['webinars'], $trend['forum'], [1]));
                    @endphp
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Tren Aktivitas 6 Bulan</h4>
                        <span class="text-xs text-slate-500">Booking • Webinar • Forum</span>
                    </div>
                    <div class="mt-4 overflow-x-auto">
                        <div class="min-w-[560px] space-y-3">
                            @foreach ($monthLabels as $index => $label)
                                @php
                                    $bookingsHeight = max(8, (int) (($trend['bookings'][$index] / $maxChart) * 84));
                                    $webinarsHeight = max(8, (int) (($trend['webinars'][$index] / $maxChart) * 84));
                                    $forumHeight = max(8, (int) (($trend['forum'][$index] / $maxChart) * 84));
                                @endphp
                                <div class="grid grid-cols-[90px,1fr] items-end gap-3">
                                    <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
                                    <div class="flex items-end gap-2 rounded-xl bg-slate-50 px-3 py-2">
                                        <div class="flex items-end gap-2">
                                            <div class="w-3 rounded-t bg-blue-700" @style(['height: '.$bookingsHeight.'px']) title="Booking: {{ $trend['bookings'][$index] }}"></div>
                                            <div class="w-3 rounded-t bg-teal-500" @style(['height: '.$webinarsHeight.'px']) title="Webinar: {{ $trend['webinars'][$index] }}"></div>
                                            <div class="w-3 rounded-t bg-orange-500" @style(['height: '.$forumHeight.'px']) title="Forum: {{ $trend['forum'][$index] }}"></div>
                                        </div>
                                        <div class="ml-2 text-[11px] text-slate-500">
                                            <span>B: {{ $trend['bookings'][$index] }}</span>
                                            <span class="mx-1">•</span>
                                            <span>W: {{ $trend['webinars'][$index] }}</span>
                                            <span class="mx-1">•</span>
                                            <span>F: {{ $trend['forum'][$index] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-5">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Jadwal Mendatang</h4>
                        <a href="{{ route('bookings.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Lihat semua</a>
                    </div>
                    <div class="mt-3 space-y-3 text-sm">
                        @forelse ($upcomingBookings as $booking)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <div>
                                    <p class="font-semibold text-slate-900">Sesi dengan {{ $booking->session?->mentor?->name ?? 'Mentor' }}</p>
                                    <p class="text-slate-500">{{ $booking->session?->tanggal?->isoFormat('D MMMM Y') ?? '-' }} • {{ $booking->session?->jam?->format('H:i') ?? '-' }} WIB</p>
                                </div>
                                <span class="rounded-full bg-orange-100 px-2 py-1 text-xs text-orange-700">{{ ucfirst($booking->status) }}</span>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada jadwal booking mendatang.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-6">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Rekomendasi Mentor</h4>
                        <a href="{{ route('mentors.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Lihat semua</a>
                    </div>
                    <div class="mt-3 space-y-3 text-sm">
                        @forelse ($recommendedMentors as $mentor)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $mentor->name }}</p>
                                    <p class="text-slate-500">{{ $mentor->alumniProfile?->position ?? 'Mentor Alumni' }} • {{ $mentor->ratings_received_count }} ulasan</p>
                                </div>
                                <a href="{{ route('mentors.index') }}" class="text-xs text-teal-700">Lihat</a>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada data mentor rekomendasi.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-6">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Webinar Terdekat</h4>
                        <a href="{{ route('webinars.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Lihat semua</a>
                    </div>
                    <div class="mt-3 space-y-2 text-sm text-slate-700">
                        @forelse ($upcomingWebinars as $registration)
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="font-semibold text-slate-900">{{ $registration->webinar?->title ?? 'Webinar' }}</p>
                                <p class="text-slate-500">{{ $registration->webinar?->starts_at?->isoFormat('D MMMM Y, HH:mm') ?? '-' }} WIB</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-slate-500">Belum ada webinar mendatang.</p>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-5 xl:col-span-12">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-500">Aktivitas Terkini</h4>
                        <a href="{{ route('notifications.index') }}" class="text-xs font-medium text-orange-600 hover:text-orange-700">Lihat notifikasi</a>
                    </div>
                    <div class="mt-3 grid gap-2 md:grid-cols-2">
                        @forelse ($recentActivities as $activity)
                            <div class="rounded-xl bg-slate-50 p-3 text-sm text-slate-700">
                                <p class="font-medium text-slate-900">{{ $activity['title'] }}</p>
                                <p class="text-xs text-slate-500">{{ $activity['time'] ?? '-' }}</p>
                            </div>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-3 text-sm text-slate-500 md:col-span-2">Belum ada aktivitas terbaru.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
