<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Riwayat Sesi</h2>
            <p class="text-sm text-slate-600">Semua sesi mentoring yang sudah selesai.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="surface-card p-6">
                <div class="space-y-3">
                    @forelse ($bookings as $booking)
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="font-semibold text-slate-900">{{ $booking->session->mentor->name }}</p>
                            <p class="text-sm text-slate-600">{{ $booking->session->tanggal->format('d M Y') }} • {{ $booking->session->jam->format('H:i') }}</p>
                            <p class="text-sm text-slate-600">Rating: {{ $booking->rating?->score ?? 'Belum ada' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada sesi selesai.</p>
                    @endforelse
                </div>

                <div class="mt-5">{{ $bookings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
