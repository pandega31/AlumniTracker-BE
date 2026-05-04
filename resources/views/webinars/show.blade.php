<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Learning Events</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Detail Webinar</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Informasi lengkap webinar, kapasitas peserta, dan aksi pendaftaran.</p>
            </div>
            <span class="badge {{ $isRecorded ? 'badge-muted' : 'badge-blue' }}">{{ $isRecorded ? 'Rekaman' : 'Live / Upcoming' }}</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#354b74)] px-6 py-5 text-white">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Host: {{ $webinar->creator->name }}</p>
                    <h3 class="mt-1 text-2xl font-semibold">{{ $webinar->title }}</h3>
                    <p class="mt-2 text-sm text-white/80">{{ $webinar->starts_at->format('d M Y H:i') }} @if($webinar->ends_at) - {{ $webinar->ends_at->format('H:i') }} @endif</p>
                </div>

                <div class="p-6">
                <div class="rounded-[14px] bg-[var(--cream)] p-5 text-[var(--navy)]">{{ $webinar->description }}</div>

                @php
                    $registeredCount = $webinar->registrations->count();
                    $capacity = $webinar->capacity ?: max(1, $registeredCount);
                    $progress = min(100, (int) round(($registeredCount / max(1, $capacity)) * 100));
                    $isRecorded = $webinar->status === 'archived' || ($webinar->ends_at && $webinar->ends_at->isPast());
                    $alreadyRegistered = $webinar->registrations->contains('user_id', auth()->id());
                @endphp

                <div class="mt-6 rounded-[14px] bg-[var(--cream)] p-4">
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-[var(--muted)]">Pendaftar: {{ $registeredCount }} / {{ $webinar->capacity ?? '∞' }}</span>
                        <span class="text-[var(--muted)]">{{ $progress }}%</span>
                    </div>
                    <progress class="h-2 w-full overflow-hidden rounded-full bg-slate-100 [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:bg-teal-600 [&::-moz-progress-bar]:bg-teal-600" value="{{ $progress }}" max="100"></progress>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    @if (!$isRecorded)
                        @if (!$alreadyRegistered)
                            <form method="POST" action="{{ route('webinar-registrations.store', $webinar) }}">
                                @csrf
                                <x-primary-button class="bg-[var(--terra)] hover:bg-[var(--terra)]/90">Daftar Gratis</x-primary-button>
                            </form>
                        @else
                            <span class="rounded-[9px] bg-[rgba(5,150,105,0.12)] px-4 py-2 text-sm font-semibold text-[var(--green)]">Anda sudah terdaftar</span>
                        @endif
                    @endif

                    @if ($isRecorded && $webinar->webinar_url)
                        <a href="{{ $webinar->webinar_url }}" target="_blank" class="btn-soft">Tonton Rekaman</a>
                    @elseif ($webinar->webinar_url)
                        <a href="{{ $webinar->webinar_url }}" target="_blank" class="btn-soft">Buka Link Webinar</a>
                    @endif
                </div>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>
