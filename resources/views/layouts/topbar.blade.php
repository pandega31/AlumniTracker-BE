@php
    $pageTitle = trim($__env->yieldContent('page-title')) ?: 'Dashboard';
    $avatar = collect(explode(' ', trim(Auth::user()?->name ?? 'U')))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
@endphp

<header class="topbar">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" class="topbar-mobile-toggle xl:hidden" x-data @click="$dispatch('toggle-sidebar')">☰</button>
        <div class="min-w-0">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[var(--muted)]">MentorLink</p>
            <h1 class="truncate text-lg font-semibold text-[var(--navy)]">{{ $pageTitle }}</h1>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('notifications.index') }}" class="topbar-icon relative">
            🔔
            @if (Auth::user()?->systemNotifications()->whereNull('read_at')->exists())
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-[var(--terra)] ring-2 ring-white"></span>
            @endif
        </a>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl border border-[var(--border)] bg-white px-3 py-2 transition hover:border-[var(--terra)] hover:bg-[rgba(196,97,74,0.04)]">
            <div class="user-avatar">{{ strtoupper($avatar ?: 'U') }}</div>
            <div class="hidden sm:block">
                <div class="text-sm font-semibold text-[var(--navy)]">{{ Auth::user()?->name }}</div>
                <div class="text-[11px] text-[var(--muted)]">{{ ucfirst(Auth::user()?->role) }}</div>
            </div>
        </a>
    </div>
</header>