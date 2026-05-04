<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Edit Lowongan</h2>
            <p class="text-sm text-slate-500">Perbarui detail posting lowongan kerja.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-700">Lowongan Saya</p>
                        <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ $job->title }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $job->company }}</p>
                    </div>
                    <a href="{{ route('jobs.show', $job) }}" class="rounded-xl bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200">Kembali</a>
                </div>

                <form method="POST" action="{{ route('jobs.update', $job) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-700">Judul Lowongan</label>
                        <input id="title" name="title" type="text" value="{{ old('title', $job->title) }}" required class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="company" class="block text-sm font-medium text-slate-700">Perusahaan</label>
                        <input id="company" name="company" type="text" value="{{ old('company', $job->company) }}" required class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        @error('company')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="location" class="block text-sm font-medium text-slate-700">Lokasi</label>
                            <input id="location" name="location" type="text" value="{{ old('location', $job->location) }}" class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="employment_type" class="block text-sm font-medium text-slate-700">Tipe Kerja</label>
                            <input id="employment_type" name="employment_type" type="text" value="{{ old('employment_type', $job->employment_type) }}" class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('employment_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="salary_range" class="block text-sm font-medium text-slate-700">Range Gaji</label>
                            <input id="salary_range" name="salary_range" type="text" value="{{ old('salary_range', $job->salary_range) }}" class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('salary_range')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="application_url" class="block text-sm font-medium text-slate-700">Link Lamaran</label>
                            <input id="application_url" name="application_url" type="url" value="{{ old('application_url', $job->application_url) }}" class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('application_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                        <textarea id="description" name="description" rows="7" required class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('description', $job->description) }}</textarea>
                        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900">Status aktif</p>
                            <p class="text-xs text-slate-500">Nonaktifkan jika lowongan sudah tidak tersedia.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $job->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            Aktif
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('jobs.show', $job) }}" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200">Batal</a>
                        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>