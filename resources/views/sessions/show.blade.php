<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Detail Sesi</h2>
            <p class="text-sm text-slate-600">Informasi lengkap sesi mentoring Anda.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="surface-card p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ $booking->session->mentor->name }}</h3>
                <p class="mt-2 text-sm text-slate-600">Tanggal: {{ $booking->session->tanggal->format('d M Y') }}</p>
                <p class="text-sm text-slate-600">Jam: {{ $booking->session->jam->format('H:i') }}</p>
                <p class="text-sm text-slate-600">Durasi: {{ $booking->session->duration_minutes }} menit</p>
                <p class="text-sm text-slate-600">Status: {{ ucfirst($booking->status) }}</p>
                @if($booking->student_note)
                    <p class="mt-3 rounded-xl bg-slate-50 p-3 text-sm text-slate-700">Topik: {{ $booking->student_note }}</p>
                @endif

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('chats.show', $booking->session->mentor) }}" class="btn-soft">Chat dengan Mentor</a>
                    @if(in_array($booking->status, ['pending', 'approved', 'confirmed'], true))
                        <form action="{{ route('sessions.cancel', $booking) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <x-danger-button>Batalkan Sesi</x-danger-button>
                        </form>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
