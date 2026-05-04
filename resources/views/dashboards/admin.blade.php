<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Ruang Admin</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Dashboard Admin</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Kontrol pengguna, konten, dan statistik platform secara menyeluruh.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-muted">Admin</span>
                <span class="badge badge-gold">Control Center</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="bg-[linear-gradient(135deg,var(--navy),#31456f)] px-6 py-6 text-white sm:px-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Control Center</p>
                            <h3 class="mt-1 text-2xl font-semibold">Pantau kesehatan platform secara menyeluruh.</h3>
                            <p class="mt-2 max-w-2xl text-sm text-white/80">Area utama untuk menjaga kualitas data, aktivitas, dan pertumbuhan komunitas.</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="btn-brand bg-[var(--terra)] hover:brightness-95">Kelola Pengguna</a>
                    </div>
                </div>

                <div class="grid gap-3 border-t border-[var(--border)] bg-white p-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="feature-tile">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Total Pengguna</p>
                        <h4 class="mt-2 text-2xl font-semibold text-[var(--navy)]">{{ $adminStats['users'] }}</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Semua akun terdaftar di platform.</p>
                    </div>
                    <div class="feature-tile">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Webinar Publik</p>
                        <h4 class="mt-2 text-2xl font-semibold text-[var(--navy)]">{{ $adminStats['active_webinars'] }}</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Event aktif yang dapat diikuti.</p>
                    </div>
                    <div class="feature-tile">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Total Thread</p>
                        <h4 class="mt-2 text-2xl font-semibold text-[var(--navy)]">{{ $adminStats['forum_threads'] }}</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Diskusi forum yang sedang berjalan.</p>
                    </div>
                    <div class="feature-tile">
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Booking Pending</p>
                        <h4 class="mt-2 text-2xl font-semibold text-[var(--navy)]">{{ $adminStats['pending_bookings'] }}</h4>
                        <p class="mt-1 text-sm text-[var(--muted)]">Permintaan sesi yang menunggu tindak lanjut.</p>
                    </div>
                </div>

                <div class="grid gap-3 border-t border-[var(--border)] bg-[var(--cream)] p-4 sm:grid-cols-2 xl:grid-cols-3">
                    <a class="feature-tile block" href="{{ route('admin.users.index') }}">
                        <p class="pill-label">Users</p>
                        <h4 class="mt-3 text-lg font-semibold text-[var(--navy)]">Kelola pengguna dan role</h4>
                        <p class="mt-2 text-sm text-[var(--muted)]">Moderasi akun, verifikasi profil, dan pastikan hak akses tetap aman.</p>
                    </a>
                    <a class="feature-tile block" href="{{ route('webinars.index') }}">
                        <p class="pill-label">Webinar</p>
                        <h4 class="mt-3 text-lg font-semibold text-[var(--navy)]">Publikasi dan moderasi webinar</h4>
                        <p class="mt-2 text-sm text-[var(--muted)]">Atur jadwal event dan jaga kualitas materi untuk peserta.</p>
                    </a>
                    <a class="feature-tile block" href="{{ route('admin.reports.index') }}">
                        <p class="pill-label">Reports</p>
                        <h4 class="mt-3 text-lg font-semibold text-[var(--navy)]">Lihat statistik utama</h4>
                        <p class="mt-2 text-sm text-[var(--muted)]">Pantau metrik aktivitas dan gunakan data untuk keputusan produk.</p>
                    </a>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="surface-card p-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Prioritas Mingguan</p>
                    <p class="mt-2 text-sm text-[var(--muted)]">Tinjau user baru, audit konten forum, dan evaluasi performa webinar aktif.</p>
                </div>
                <div class="surface-card p-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">Kesehatan Platform</p>
                    <p class="mt-2 text-sm text-[var(--muted)]">Pastikan respons mentoring cepat, diskusi forum aktif, dan aplikasi kerja relevan.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
