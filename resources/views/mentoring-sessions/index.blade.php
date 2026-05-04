<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Mentoring Sessions</h2>
            <p class="text-sm text-slate-500">Kelola sesi mentoring yang tersedia.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-4">
                @forelse ($sessions as $session)
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $session->mentor->name }}</h3>
                        <p class="text-sm text-slate-600">{{ $session->tanggal->format('d M Y') }} - {{ $session->jam->format('H:i') }}</p>
                        <p class="text-sm text-slate-500">Status: {{ $session->status }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">Belum ada sesi mentoring.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $sessions->links() }}</div>
        </div>
    </div>
</x-app-layout>
