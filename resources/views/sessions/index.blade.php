<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Jadwal Sesi</h2>
            <p class="text-sm text-slate-600">Pantau sesi mendatang, selesai, dan dibatalkan.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-slate-900">Mendatang</h3>
                    <a href="{{ route('sessions.history') }}" class="text-sm text-orange-600">Lihat riwayat</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse ($upcoming as $booking)
                        <a href="{{ route('sessions.show', $booking) }}" class="block rounded-xl bg-slate-50 p-4">
                            <p class="font-semibold text-slate-900">{{ $booking->session->mentor->name }}</p>
                            <p class="text-sm text-slate-600">{{ $booking->session->tanggal->format('d M Y') }} • {{ $booking->session->jam->format('H:i') }}</p>
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada sesi mendatang.</p>
                    @endforelse
                </div>
            </section>

            <div class="grid gap-6 md:grid-cols-2">
                <section class="surface-card p-6">
                    <h3 class="text-base font-semibold text-slate-900">Selesai</h3>
                    <div class="mt-3 space-y-2">
                        @forelse ($completed as $booking)
                            <div class="rounded-xl bg-slate-50 p-3 text-sm text-slate-700">{{ $booking->session->mentor->name }} • {{ $booking->session->tanggal->format('d M Y') }}</div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada sesi selesai.</p>
                        @endforelse
                    </div>
                </section>

                <section class="surface-card p-6">
                    <h3 class="text-base font-semibold text-slate-900">Dibatalkan</h3>
                    <div class="mt-3 space-y-2">
                        @forelse ($cancelled as $booking)
                            <div class="rounded-xl bg-slate-50 p-3 text-sm text-slate-700">{{ $booking->session->mentor->name }} • {{ $booking->session->tanggal->format('d M Y') }}</div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada sesi dibatalkan.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
