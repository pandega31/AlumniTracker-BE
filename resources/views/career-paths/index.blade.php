<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Roadmap</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Career Path</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Visualisasi jalur karier dan langkah-langkahnya.</p>
            </div>
            <span class="badge badge-muted">{{ $careerPaths->total() }} path</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-[14px] border border-[var(--border)] bg-[var(--navy)] px-6 py-5 text-white shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Guidance</p>
                <h3 class="mt-1 text-xl font-semibold">Telusuri jalur karier yang disusun dari langkah yang jelas.</h3>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($careerPaths as $careerPath)
                    <a href="{{ route('career-paths.show', $careerPath) }}" class="feature-tile block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Career Track</p>
                        <h3 class="mt-2 text-lg font-semibold text-[var(--navy)]">{{ $careerPath->title }}</h3>
                        <p class="mt-1 text-sm text-[var(--muted)]">{{ $careerPath->user->name }}</p>
                    </a>
                @empty
                    <div class="surface-card p-6 text-[var(--muted)]">Belum ada career path.</div>
                @endforelse
            </div>
            <div class="mt-6">{{ $careerPaths->links() }}</div>
        </div>
    </div>
</x-app-layout>
