<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Alumni</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Statistik Alumni</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Ringkasan performa mentoring, rating, dan referral.</p>
            </div>
            <div class="flex gap-2 text-sm">
                <a href="{{ route('alumni.statistics.index', ['period' => 'month']) }}" class="{{ $period === 'month' ? 'btn-brand' : 'btn-soft' }} !px-3 !py-2">Bulan Ini</a>
                <a href="{{ route('alumni.statistics.index', ['period' => '3m']) }}" class="{{ $period === '3m' ? 'btn-brand' : 'btn-soft' }} !px-3 !py-2">3 Bulan</a>
                <a href="{{ route('alumni.statistics.index', ['period' => '1y']) }}" class="{{ $period === '1y' ? 'btn-brand' : 'btn-soft' }} !px-3 !py-2">1 Tahun</a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Sesi Selesai</p>
                    <p class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $sessionsCompleted }}</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Total Mentee</p>
                    <p class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalMentee }}</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Jam Mentoring</p>
                    <p class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalHours }}</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Rating Rata-rata</p>
                    <p class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $avgRating > 0 ? $avgRating : '-' }}</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Referral Berhasil</p>
                    <p class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $referralSuccess }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <section class="surface-card p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-[var(--navy)]">Sesi per Bulan</h3>
                        <span class="text-xs text-[var(--muted)]">Bar chart</span>
                    </div>
                    @php
                        $maxMonthCount = max(1, (int) $sessionsByMonth->max('count'));
                    @endphp
                    <div class="mt-4 space-y-3">
                        @forelse ($sessionsByMonth as $month)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs text-slate-600">
                                    <span>{{ $month['label'] }}</span>
                                    <span>{{ $month['count'] }} sesi</span>
                                </div>
                                <progress class="h-2 w-full overflow-hidden rounded-full bg-slate-100 [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:bg-teal-600 [&::-moz-progress-bar]:bg-teal-600" value="{{ $month['count'] }}" max="{{ $maxMonthCount }}"></progress>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--muted)]">Belum ada data sesi untuk periode ini.</p>
                        @endforelse
                    </div>
                </section>

                <section class="surface-card p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-[var(--navy)]">Distribusi Rating</h3>
                        <span class="text-xs text-[var(--muted)]">1-5 bintang</span>
                    </div>
                    @php
                        $maxRatingCount = max(1, (int) $ratingDistribution->max());
                    @endphp
                    <div class="mt-4 space-y-3">
                        @foreach ($ratingDistribution as $star => $count)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs text-[var(--muted)]">
                                    <span>{{ $star }} bintang</span>
                                    <span>{{ $count }}</span>
                                </div>
                                <progress class="h-2 w-full overflow-hidden rounded-full bg-slate-100 [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:bg-orange-500 [&::-moz-progress-bar]:bg-orange-500" value="{{ $count }}" max="{{ $maxRatingCount }}"></progress>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <section class="surface-card p-6">
                <h3 class="text-base font-semibold text-[var(--navy)]">Mentee Aktif</h3>
                <p class="mt-1 text-sm text-[var(--muted)]">Progress berdasarkan jumlah sesi selama periode terpilih.</p>
                <div class="mt-4 space-y-3">
                    @forelse ($activeMentees as $mentee)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm text-[var(--navy)]">
                                <span>{{ $mentee['name'] }}</span>
                                <span>{{ $mentee['session_count'] }} sesi</span>
                            </div>
                            <progress class="h-2 w-full overflow-hidden rounded-full bg-slate-100 [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:bg-blue-600 [&::-moz-progress-bar]:bg-blue-600" value="{{ $mentee['progress'] }}" max="100"></progress>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada mentee aktif di periode ini.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
