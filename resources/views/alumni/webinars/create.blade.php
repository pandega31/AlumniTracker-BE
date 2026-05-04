<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Alumni</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Buat Webinar</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Publikasikan webinar baru untuk mahasiswa dan alumni.</p>
            </div>
            <span class="badge badge-gold">Event Builder</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 rounded-[14px] border border-[var(--border)] bg-[var(--navy)] px-6 py-5 text-white shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-white/70">Quick Brief</p>
                <h3 class="mt-1 text-xl font-semibold">Susun judul, waktu, dan kapasitas dengan struktur yang jelas.</h3>
                <p class="mt-1 text-sm text-white/80">Gunakan panel ini untuk menyiapkan event yang rapi sebelum dipublikasikan.</p>
            </div>

            <section class="surface-card p-6 sm:p-8">
                <form method="POST" action="{{ route('alumni.webinars.store') }}" class="grid gap-4 md:grid-cols-2">
                    @csrf

                    <div class="md:col-span-2">
                        <x-input-label for="title" :value="__('Judul Webinar')" />
                        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="description" :value="__('Deskripsi')" />
                        <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]" required>{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="starts_at" :value="__('Waktu Mulai')" />
                        <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="old('starts_at')" required />
                        <x-input-error :messages="$errors->get('starts_at')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="ends_at" :value="__('Waktu Selesai')" />
                        <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1 block w-full" :value="old('ends_at')" />
                        <x-input-error :messages="$errors->get('ends_at')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="webinar_url" :value="__('Link Webinar / Recording')" />
                        <x-text-input id="webinar_url" name="webinar_url" type="url" class="mt-1 block w-full" :value="old('webinar_url')" placeholder="https://..." />
                        <x-input-error :messages="$errors->get('webinar_url')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="location" :value="__('Lokasi')" />
                        <x-text-input id="location" name="location" class="mt-1 block w-full" :value="old('location')" placeholder="Online / Offline" />
                        <x-input-error :messages="$errors->get('location')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="capacity" :value="__('Kapasitas')" />
                        <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full" :value="old('capacity')" />
                        <x-input-error :messages="$errors->get('capacity')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-xl border-[var(--border)] bg-[var(--cream)] text-[var(--navy)]" required>
                            <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                            <option value="archived" @selected(old('status') === 'archived')>Archived (Rekaman)</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>

                    <div class="md:col-span-2">
                        <x-primary-button>Publikasikan Webinar</x-primary-button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
