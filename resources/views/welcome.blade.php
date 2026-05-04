<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AlumniTracker</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="relative min-h-screen overflow-hidden">
            <div class="absolute inset-0 hero-grid opacity-50"></div>
            <div class="hero-orb left-0 top-0 h-72 w-72 bg-teal-300/20"></div>
            <div class="hero-orb right-0 top-20 h-80 w-80 bg-orange-300/20"></div>
            <div class="hero-orb bottom-0 left-1/3 h-64 w-64 bg-sky-300/15"></div>

            <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
                <header class="surface-card flex flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-teal-700 text-white shadow-lg shadow-teal-700/20">
                            <span class="text-sm font-bold">AT</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-700">AlumniTracker</p>
                            <h1 class="mt-1 text-base font-semibold text-slate-900 sm:text-lg">Career network yang terasa hidup, bukan sekadar portal.</h1>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-brand">Masuk Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-soft">Login</a>
                            <a href="{{ route('register') }}" class="btn-brand">Daftar</a>
                        @endauth
                    </div>
                </header>

                <main class="grid flex-1 items-center gap-8 py-10 lg:grid-cols-[1.1fr_0.9fr] lg:py-14">
                    <section class="space-y-8">
                        <div class="space-y-5">
                            <span class="pill-label">Mentoring + Forum + Webinar + Jobs</span>
                            <div class="space-y-4">
                                <h2 class="max-w-3xl text-4xl font-semibold leading-tight text-slate-900 sm:text-5xl lg:text-6xl">Bangun jalur karier kampus dengan komunitas yang benar-benar aktif.</h2>
                                <p class="max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">AlumniTracker menyatukan mentor alumni, diskusi forum, webinar, peluang kerja, dan dashboard progres dalam satu pengalaman yang rapi, modern, dan mudah dipakai di desktop maupun mobile.</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('register') }}" class="btn-brand">Mulai Sekarang</a>
                            <a href="{{ route('login') }}" class="btn-soft">Saya Sudah Punya Akun</a>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="feature-tile">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-700">Mentoring</p>
                                <p class="mt-3 text-sm text-slate-600">Jadwalkan sesi, beri rating, dan lacak progres karier.</p>
                            </div>
                            <div class="feature-tile">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-700">Forum</p>
                                <p class="mt-3 text-sm text-slate-600">Diskusi, pin thread, best answer, dan upvote komentar.</p>
                            </div>
                            <div class="feature-tile">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">Jobs</p>
                                <p class="mt-3 text-sm text-slate-600">Post lowongan, edit posting, dan lacak lamaran mahasiswa.</p>
                            </div>
                        </div>
                    </section>

                    <aside class="space-y-5 lg:pl-4">
                        <div class="surface-card overflow-hidden p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-orange-700">Live Snapshot</p>
                                    <h3 class="mt-2 text-2xl font-semibold text-slate-900">Satu dashboard untuk semua peran</h3>
                                </div>
                                <div class="rounded-2xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Realtime</div>
                            </div>

                            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                                <div class="rounded-2xl bg-teal-50 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Mahasiswa</p>
                                    <p class="mt-2 text-sm text-slate-700">Cari mentor, ikuti webinar, kirim aplikasi kerja, dan pantau aktivitas belajar.</p>
                                </div>
                                <div class="rounded-2xl bg-orange-50 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-orange-700">Alumni</p>
                                    <p class="mt-2 text-sm text-slate-700">Buka jadwal mentoring, post lowongan, dan bangun reputasi profesional.</p>
                                </div>
                            </div>

                            <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-slate-900">Data demo siap pakai</p>
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-medium text-slate-500">Seeded</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-600">Landing, dashboard, forum, webinar, chat, dan lowongan sudah berisi data contoh yang realistis.</p>
                            </div>
                        </div>

                        <div class="surface-card p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-teal-700">Mengapa AlumniTracker</p>
                                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Didesain untuk alur yang jelas</h3>
                                </div>
                                <span class="text-2xl">✦</span>
                            </div>
                            <ul class="mt-4 space-y-3 text-sm text-slate-600">
                                <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-teal-500"></span><span>Role-based experience untuk mahasiswa, alumni, dan admin.</span></li>
                                <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-orange-500"></span><span>Visual hierarchy yang tegas untuk action utama dan status penting.</span></li>
                                <li class="flex gap-3"><span class="mt-1 h-2.5 w-2.5 rounded-full bg-sky-500"></span><span>Konten dirancang agar siap dipresentasikan tanpa terasa kosong.</span></li>
                            </ul>
                        </div>
                    </aside>
                </main>
            </div>
        </div>
    </body>
</html>
