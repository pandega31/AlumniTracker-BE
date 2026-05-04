<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Roadmap</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Detail Career Path</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Langkah-langkah karier yang direkomendasikan.</p>
            </div>
            <span class="badge badge-gold">{{ $careerPath->steps->count() }} steps</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#31456f)] px-6 py-6 text-white sm:px-8">
                    <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Path Overview</p>
                    <h3 class="mt-1 text-2xl font-semibold">{{ $careerPath->title }}</h3>
                </div>
                <div class="p-6 sm:p-8">
                    <div class="rounded-xl bg-[var(--cream)] p-4 text-[var(--navy)]">
                        {{ $careerPath->description }}
                    </div>
                </div>
            </div>

            <div class="surface-card p-6 sm:p-8">
                <h4 class="text-lg font-semibold text-[var(--navy)]">Steps</h4>
                <div class="mt-4 space-y-3">
                    @forelse ($careerPath->steps as $step)
                        <div class="rounded-xl border border-[var(--border)] bg-[var(--cream)] p-4">
                            <p class="font-semibold text-[var(--navy)]">{{ $step->step_order }}. {{ $step->title }}</p>
                            <p class="text-sm text-[var(--muted)]">{{ $step->description }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada step.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
