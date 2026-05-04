<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Account Center</p>
            <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">{{ __('Profile') }}</h2>
            <p class="mt-1 text-sm text-[var(--muted)]">Kelola profil, kata sandi, dan sesi login perangkat.</p>
            </div>
            <span class="badge badge-muted">Keamanan Akun</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
                <div class="surface-card p-4 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="surface-card p-4 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="surface-card p-4 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>

                <div class="surface-card p-4 sm:p-8">
                    <section>
                        <header>
                            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[var(--terra)]">
                                {{ __('Logout') }}
                            </p>

                            <p class="mt-2 text-sm text-[var(--muted)]">
                                {{ __('Keluar dari akun pada perangkat ini.') }}
                            </p>
                        </header>

                        <form method="POST" action="{{ route('logout') }}" class="mt-6">
                            @csrf

                            <x-danger-button class="bg-[var(--terra)] hover:bg-[var(--terra)]/90">
                                {{ __('Log Out') }}
                            </x-danger-button>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
