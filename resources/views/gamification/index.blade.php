<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Gamification</h2>
            <p class="text-sm text-slate-600">Pantau XP, level, dan progres aktivitasmu.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="surface-card p-6">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Level Saat Ini</p>
                <h3 class="mt-1 text-3xl font-semibold text-slate-900">Level {{ $level }}</h3>
                <p class="mt-1 text-sm text-slate-600">Total XP: {{ $xp }}</p>
            </section>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="surface-card p-5">
                    <p class="text-xs text-slate-500">Sesi Selesai</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $sessionsCompleted }}</p>
                </div>
                <div class="surface-card p-5">
                    <p class="text-xs text-slate-500">Thread Forum</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $forumPosts }}</p>
                </div>
                <div class="surface-card p-5">
                    <p class="text-xs text-slate-500">Webinar Diikuti</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $webinarsJoined }}</p>
                </div>
            </div>

            <section class="surface-card p-6">
                <h4 class="text-base font-semibold text-slate-900">Badge (Demo)</h4>
                <div class="mt-3 flex flex-wrap gap-2 text-sm">
                    <span class="rounded-full bg-teal-100 px-3 py-1 text-teal-800">First Session</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">Forum Starter</span>
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-orange-800">Webinar Explorer</span>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
