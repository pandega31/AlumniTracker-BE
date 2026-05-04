<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Notifikasi</h2>
                <p class="text-sm text-slate-600">Update aktivitas terbaru untuk akun Anda.</p>
            </div>
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')
                <x-secondary-button>Tandai semua dibaca</x-secondary-button>
            </form>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="surface-card p-6">
                <div class="space-y-6">
                    @forelse ($groupedNotifications as $group => $items)
                        <section>
                            <h3 class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $group }}</h3>
                            <div class="space-y-3">
                                @foreach ($items as $item)
                                    @php
                                        $notification = $item['model'];
                                        $meta = $item['meta'];
                                    @endphp
                                    <div class="rounded-xl border p-4 {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-teal-200 bg-teal-50' }}">
                                        <div class="flex items-center gap-2">
                                            <span class="text-base">{{ $meta['icon'] }}</span>
                                            <p class="text-sm font-semibold text-slate-900">{{ $meta['title'] }}</p>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-700">{{ $notification->data['message'] ?? 'Notifikasi sistem.' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $notification->created_at?->diffForHumans() }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada notifikasi.</p>
                    @endforelse
                </div>
                <div class="mt-5">{{ $notifications->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
