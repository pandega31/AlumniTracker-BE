<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Mentoring</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Booking Mentoring</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Daftar booking mentoring yang terkait dengan akun Anda.</p>
            </div>
            <span class="badge badge-muted">{{ $bookings->total() }} booking</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-[14px] border border-[var(--border)] bg-[var(--navy)] px-6 py-5 text-white shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Quick Overview</p>
                <h3 class="mt-1 text-xl font-semibold">Pantau riwayat booking dan status sesi dari satu tempat.</h3>
            </div>

            <div class="space-y-4">
                @forelse ($bookings as $booking)
                    <div class="surface-card p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">{{ ucfirst($booking->status) }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-[var(--navy)]">{{ $booking->session->mentor->name }}</h3>
                                <p class="text-sm text-[var(--muted)]">{{ $booking->session->tanggal->format('d M Y') }} • {{ $booking->session->jam->format('H:i') }}</p>
                            </div>
                            <span class="badge {{ $booking->status === 'approved' ? 'badge-green' : ($booking->status === 'pending' ? 'badge-gold' : 'badge-muted') }}">{{ $booking->status }}</span>
                        </div>
                        <div class="mt-4 rounded-xl bg-[var(--cream)] p-4 text-sm text-[var(--muted)]">
                            <p class="font-semibold text-[var(--navy)]">Catatan sesi</p>
                            <p class="mt-1">{{ $booking->student_note ?: 'Tidak ada catatan tambahan.' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="surface-card p-6 text-[var(--muted)]">Belum ada booking.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $bookings->links() }}</div>
        </div>
    </div>
</x-app-layout>
