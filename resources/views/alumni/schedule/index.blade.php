<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Alumni</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Kelola Jadwal Mentoring</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Atur slot tersedia (open) atau tutup (closed) berdasarkan tanggal dan jam.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">{{ $upcomingSessions->count() }} sesi mendatang</span>
                <span class="badge badge-gold">Mentoring</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,0.7fr)] lg:px-8">
            <section class="surface-card p-6">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Kalender</p>
                        <h3 class="mt-1 text-lg font-semibold text-[var(--navy)]">{{ $month->translatedFormat('F Y') }}</h3>
                    </div>
                    <div class="flex flex-wrap gap-2 text-sm">
                        <a href="{{ route('alumni.schedule.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn-soft !px-3 !py-2">Sebelumnya</a>
                        <a href="{{ route('alumni.schedule.index', ['month' => now()->format('Y-m')]) }}" class="btn-soft !px-3 !py-2">Bulan Ini</a>
                        <a href="{{ route('alumni.schedule.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn-soft !px-3 !py-2">Berikutnya</a>
                    </div>
                </div>

                <div class="grid grid-cols-7 gap-2 text-center text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">
                    <div>Sen</div>
                    <div>Sel</div>
                    <div>Rab</div>
                    <div>Kam</div>
                    <div>Jum</div>
                    <div>Sab</div>
                    <div>Min</div>
                </div>

                <div class="mt-2 grid grid-cols-7 gap-2">
                    @foreach ($days as $day)
                        @php
                            $dateKey = $day->toDateString();
                            $daySessions = $sessions->get($dateKey, collect());
                            $isCurrentMonth = $day->month === $month->month;
                            $bookedCount = (int) ($bookingCounts[$dateKey] ?? 0);
                        @endphp
                        <div class="min-h-24 rounded-xl border p-2 {{ $isCurrentMonth ? 'border-[var(--border)] bg-white' : 'border-[var(--border)] bg-[var(--cream)] text-[var(--muted)] opacity-70' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold">{{ $day->day }}</span>
                                @if ($daySessions->isNotEmpty())
                                    <span class="rounded-full bg-[rgba(5,150,105,0.12)] px-2 py-0.5 text-[10px] font-semibold text-[var(--green)]">{{ $daySessions->count() }} slot</span>
                                @endif
                            </div>

                            @if ($bookedCount > 0)
                                <p class="mt-1 text-[11px] text-[var(--terra)]">{{ $bookedCount }} booking</p>
                            @endif

                            <div class="mt-2 space-y-1">
                                @foreach ($daySessions->take(2) as $slot)
                                    <div class="rounded-lg px-2 py-1 text-[11px] {{ $slot->status === 'available' ? 'bg-[rgba(5,150,105,0.1)] text-[var(--green)]' : ($slot->status === 'booked' ? 'bg-[rgba(196,97,74,0.1)] text-[var(--terra)]' : 'bg-[var(--cream2)] text-[var(--muted)]') }}">
                                        {{ $slot->jam->format('H:i') }} • {{ $slot->status }}
                                    </div>
                                @endforeach
                                @if ($daySessions->count() > 2)
                                    <p class="text-[11px] text-[var(--muted)]">+{{ $daySessions->count() - 2 }} slot lain</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <aside class="space-y-6 self-start">
                <section class="surface-card p-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Tambah / Ubah Slot</p>
                    <h3 class="mt-1 text-base font-semibold text-[var(--navy)]">Buat slot mentoring</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">Jika tanggal+jam sudah ada, statusnya akan diperbarui.</p>

                    <form method="POST" action="{{ route('alumni.schedule.store') }}" class="mt-4 space-y-3">
                        @csrf

                        <div>
                            <x-input-label for="tanggal" :value="__('Tanggal')" />
                            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full" :value="old('tanggal', now()->toDateString())" required />
                            <x-input-error class="mt-1" :messages="$errors->get('tanggal')" />
                        </div>

                        <div>
                            <x-input-label for="jam" :value="__('Jam')" />
                            <x-text-input id="jam" name="jam" type="time" class="mt-1 block w-full" :value="old('jam', '19:00')" required />
                            <x-input-error class="mt-1" :messages="$errors->get('jam')" />
                        </div>

                        <div>
                            <x-input-label for="duration_minutes" :value="__('Durasi (menit)')" />
                            <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="15" max="240" class="mt-1 block w-full" :value="old('duration_minutes', 60)" />
                            <x-input-error class="mt-1" :messages="$errors->get('duration_minutes')" />
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status Slot')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]">
                                <option value="available" @selected(old('status') === 'available')>Open / Available</option>
                                <option value="closed" @selected(old('status') === 'closed')>Closed</option>
                            </select>
                            <x-input-error class="mt-1" :messages="$errors->get('status')" />
                        </div>

                        <div>
                            <x-input-label for="location" :value="__('Link / Lokasi')" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location')" placeholder="Zoom / GMeet / Offline" />
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Catatan')" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300" placeholder="Catatan tambahan untuk mentee.">{{ old('notes') }}</textarea>
                        </div>

                        <x-primary-button>Simpan Slot</x-primary-button>
                    </form>
                </section>

                <section class="surface-card p-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Sesi Mendatang</p>
                    <h3 class="mt-1 text-base font-semibold text-[var(--navy)]">Slot terdekat</h3>
                    <div class="mt-3 space-y-2">
                        @forelse ($upcomingSessions as $slot)
                            <div class="rounded-xl bg-[var(--cream)] p-3 text-sm">
                                <p class="font-semibold text-[var(--navy)]">{{ $slot->tanggal->format('d M Y') }} • {{ $slot->jam->format('H:i') }}</p>
                                <p class="text-[var(--muted)]">{{ ucfirst($slot->status) }} • {{ $slot->duration_minutes }} menit</p>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--muted)]">Belum ada sesi mendatang.</p>
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
