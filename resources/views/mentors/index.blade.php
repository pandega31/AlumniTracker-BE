<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Cari Mentor</h2>
            <p class="text-sm text-slate-500">Filter alumni berdasarkan keahlian, perusahaan, atau nama.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="mb-6 flex gap-3">
                <input name="search" value="{{ request('search') }}" class="w-full rounded-xl border-slate-300" placeholder="Cari mentor...">
                <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Cari</button>
            </form>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($mentors as $mentor)
                    <a href="{{ route('mentors.show', $mentor) }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm text-slate-500">{{ $mentor->expertise ?? 'Mentor Alumni' }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $mentor->user->name }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $mentor->company ?? '-' }} - {{ $mentor->position ?? '-' }}</p>
                    </a>
                @empty
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">Belum ada mentor tersedia.</div>
                @endforelse
            </div>

            <div class="mt-6">{{ $mentors->links() }}</div>
        </div>
    </div>
</x-app-layout>
