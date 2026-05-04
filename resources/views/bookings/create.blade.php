<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Mentoring</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Booking Sesi Mentoring</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Pilih slot yang tersedia untuk mentor {{ $mentor->user->name }}.</p>
            </div>
            <span class="badge badge-muted">{{ $sessions->count() }} slot tersedia</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)] lg:px-8">
            <section class="surface-card p-6 sm:p-8">
                <div class="mb-5 rounded-[14px] bg-[var(--navy)] px-5 py-4 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Quick Brief</p>
                    <h3 class="mt-1 text-xl font-semibold">Pilih slot yang paling sesuai dengan agenda dan topikmu.</h3>
                </div>

                @if ($sessions->isEmpty())
                    <p class="text-sm text-[var(--muted)]">Belum ada slot tersedia untuk mentor ini.</p>
                @else
                    <form method="POST" action="{{ route('mentors.booking.store', $mentor) }}" class="space-y-4">
                        @csrf

                        <div>
                            <x-input-label for="session_id" :value="__('Pilih Slot')" />
                            <select id="session_id" name="session_id" class="mt-1 block w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]" required>
                                <option value="">-- Pilih tanggal & jam --</option>
                                @foreach ($sessions as $session)
                                    <option value="{{ $session->id }}" @selected(old('session_id') == $session->id)>
                                        {{ $session->tanggal->format('d M Y') }} • {{ $session->jam->format('H:i') }} ({{ $session->duration_minutes }} menit)
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('session_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="student_note" :value="__('Topik / Catatan Sesi')" />
                            <textarea id="student_note" name="student_note" rows="4" class="mt-1 block w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]" placeholder="Contoh: Persiapan interview backend.">{{ old('student_note') }}</textarea>
                            <x-input-error :messages="$errors->get('student_note')" class="mt-2" />
                        </div>

                        <x-primary-button>
                            {{ __('Kirim Permintaan Booking') }}
                        </x-primary-button>
                    </form>
                @endif
            </section>

            <aside class="surface-card p-6 self-start">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Ringkasan Mentor</p>
                <h3 class="mt-1 text-base font-semibold text-[var(--navy)]">{{ $mentor->user->name }}</h3>
                <div class="mt-4 space-y-3 text-sm text-[var(--muted)]">
                    <div class="rounded-xl bg-[var(--cream)] p-3">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[var(--terra)]">Perusahaan</p>
                        <p class="mt-1 text-[var(--navy)]">{{ $mentor->company ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl bg-[var(--cream)] p-3">
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[var(--terra)]">Keahlian</p>
                        <p class="mt-1 text-[var(--navy)]">{{ $mentor->expertise ?? '-' }}</p>
                    </div>
                </div>
                <a href="{{ route('mentors.show', $mentor) }}" class="mt-4 inline-flex text-sm font-medium text-[var(--terra)] hover:text-[var(--navy)]">Lihat profil mentor</a>
            </aside>
        </div>
    </div>
</x-app-layout>
