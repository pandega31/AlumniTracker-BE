@php
    $user = Auth::user();
    $roleLabel = match ($user?->role) {
        'alumni' => 'Alumni',
        'admin' => 'Admin',
        default => 'Mahasiswa',
    };
    $roleMeta = match ($user?->role) {
        'alumni' => $user?->alumniProfile?->company ?? 'Mentor Alumni',
        'admin' => 'System Control',
        default => $user?->mahasiswaProfile?->study_program ?? 'Semua Jurusan',
    };
    $avatar = collect(explode(' ', trim($user?->name ?? 'U')))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
@endphp

<aside class="sidebar hidden xl:flex">
    <a href="{{ route('dashboard') }}" class="sb-logo">
        Mentor<span class="text-[var(--terra)]">Link</span>
    </a>

    <div class="sb-user">
        <div class="sb-av {{ $user?->isAlumni() ? 'sb-av--navy' : '' }}">{{ strtoupper($avatar ?: 'U') }}</div>
        <div class="min-w-0">
            <div class="sb-uname truncate">{{ $user?->name }}</div>
            <div class="sb-urole truncate">{{ $roleLabel }} · {{ $roleMeta }}</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>🏠</span> Dashboard</a>

        @if ($user?->isMahasiswa())
            <a href="{{ route('mentors.index') }}" class="nav-item {{ request()->routeIs('mentors.*') ? 'active' : '' }}"><span>🔍</span> Cari Mentor</a>
            <a href="{{ route('sessions.index') }}" class="nav-item {{ request()->routeIs('sessions.*') ? 'active' : '' }}"><span>📅</span> Jadwal Sesi</a>
            <a href="{{ route('career-paths.index') }}" class="nav-item {{ request()->routeIs('career-paths.*') ? 'active' : '' }}"><span>🗺️</span> Career Path</a>
            <a href="{{ route('jobs.index') }}" class="nav-item {{ request()->routeIs('jobs.*') ? 'active' : '' }}"><span>💼</span> Job Referral</a>
            <a href="{{ route('webinars.index') }}" class="nav-item {{ request()->routeIs('webinars.*') ? 'active' : '' }}"><span>🎥</span> Webinar</a>
            <a href="{{ route('forum-threads.index') }}" class="nav-item {{ request()->routeIs('forum-threads.*') ? 'active' : '' }}"><span>💬</span> Forum</a>
            <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}"><span>🔔</span> Notifikasi</a>
            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}"><span>⚙️</span> Pengaturan</a>
        @elseif ($user?->isAlumni())
            <a href="{{ route('alumni.schedule.index') }}" class="nav-item {{ request()->routeIs('alumni.schedule.*') ? 'active' : '' }}"><span>📅</span> Kelola Jadwal</a>
            <a href="{{ route('jobs.index') }}" class="nav-item {{ request()->routeIs('jobs.*') ? 'active' : '' }}"><span>💼</span> Post Lowongan</a>
            <a href="{{ route('alumni.statistics.index') }}" class="nav-item {{ request()->routeIs('alumni.statistics.*') ? 'active' : '' }}"><span>📊</span> Statistik</a>
            <a href="{{ route('alumni.webinars.create') }}" class="nav-item {{ request()->routeIs('alumni.webinars.*') ? 'active' : '' }}"><span>🎥</span> Buat Webinar</a>
            <a href="{{ route('forum-threads.index') }}" class="nav-item {{ request()->routeIs('forum-threads.*') ? 'active' : '' }}"><span>💬</span> Forum</a>
            <a href="{{ route('bookings.index') }}" class="nav-item {{ request()->routeIs('bookings.*') ? 'active' : '' }}"><span>📨</span> Permintaan Sesi</a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"><span>👤</span> Profil Saya</a>
        @else
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}"><span>🛡️</span> Admin</a>
            <a href="{{ route('webinars.index') }}" class="nav-item {{ request()->routeIs('webinars.*') ? 'active' : '' }}"><span>🎥</span> Webinar</a>
            <a href="{{ route('forum-threads.index') }}" class="nav-item {{ request()->routeIs('forum-threads.*') ? 'active' : '' }}"><span>💬</span> Forum</a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"><span>👤</span> Profil Saya</a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost w-full justify-center">Keluar</button>
        </form>
    </div>
</aside>