<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Admin</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Laporan & Statistik</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Ringkasan jumlah data utama dalam aplikasi.</p>
            </div>
            <span class="badge badge-gold">Monitoring</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Users</p>
                    <h3 class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalUsers }}</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">Total akun aktif di platform.</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Jobs</p>
                    <h3 class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalJobs }}</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">Lowongan yang pernah diposting.</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Webinars</p>
                    <h3 class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalWebinars }}</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">Sesi webinar tersedia dan historis.</p>
                </div>
                <div class="feature-tile">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Bookings</p>
                    <h3 class="mt-2 text-3xl font-semibold text-[var(--navy)]">{{ $totalBookings }}</h3>
                    <p class="mt-1 text-sm text-[var(--muted)]">Total booking mentoring yang tercatat.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
