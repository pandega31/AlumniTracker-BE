<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Detail Mentor</h2>
            <p class="text-sm text-slate-500">Profil lengkap alumni dan jadwal mentoring.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-2xl font-semibold text-slate-900">{{ $mentor->user->name }}</h3>
                <p class="mt-1 text-slate-600">{{ $mentor->company ?? '-' }} - {{ $mentor->position ?? '-' }}</p>
                <p class="mt-4 text-slate-700">{{ $mentor->bio ?? 'Belum ada bio mentor.' }}</p>
                @if (auth()->user()->isMahasiswa())
                    <a href="{{ route('mentors.booking.create', $mentor) }}" class="btn-brand mt-5">Booking Sesi</a>
                @endif
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h4 class="text-lg font-semibold text-slate-900">Jadwal Mentoring</h4>
                <div class="mt-4 space-y-3">
                    @forelse ($mentor->mentoringSessions as $session)
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="font-medium text-slate-900">{{ $session->tanggal->format('d M Y') }} - {{ $session->jam->format('H:i') }}</p>
                            <p class="text-sm text-slate-600">{{ $session->status }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada jadwal mentoring.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
