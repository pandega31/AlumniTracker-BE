<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-900">Profil Mahasiswa</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('mahasiswa.profile.update') }}" class="space-y-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700">NIM</label>
                    <input name="nim" value="{{ old('nim', $profile->nim) }}" class="mt-1 w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Program Studi</label>
                    <input name="study_program" value="{{ old('study_program', $profile->study_program) }}" class="mt-1 w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Semester</label>
                    <input name="semester" value="{{ old('semester', $profile->semester) }}" class="mt-1 w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Bio</label>
                    <textarea name="bio" class="mt-1 w-full rounded-xl border-slate-300">{{ old('bio', $profile->bio) }}</textarea>
                </div>
                <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
