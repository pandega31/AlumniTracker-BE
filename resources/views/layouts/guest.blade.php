<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_0%,rgba(196,97,74,0.14),transparent_34%),radial-gradient(circle_at_86%_18%,rgba(27,42,74,0.12),transparent_34%),linear-gradient(180deg,rgba(245,240,232,0.88),rgba(245,240,232,0.96))]"></div>
            <div class="hero-orb left-6 top-10 h-36 w-36 bg-[rgba(196,97,74,0.22)]"></div>
            <div class="hero-orb right-6 top-24 h-44 w-44 bg-[rgba(27,42,74,0.14)]"></div>

            <div class="relative w-full max-w-md">
                <div class="mb-6 text-center">
                    <a href="/">
                        <x-application-logo class="mx-auto h-14 w-14 fill-current text-[var(--navy)]" />
                    </a>
                    <p class="mt-3 text-xs font-extrabold uppercase tracking-[0.28em] text-[var(--terra)]">MentorLink</p>
                    <p class="mt-2 text-sm text-[var(--muted)]">Platform mentoring alumni–mahasiswa universitas.</p>
                </div>

                <div class="surface-card overflow-hidden px-6 py-6 sm:px-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
