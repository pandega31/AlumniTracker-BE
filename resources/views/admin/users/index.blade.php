<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[var(--terra)]">Admin</p>
                <h2 class="mt-1 text-2xl font-semibold text-[var(--navy)]">Kelola Pengguna</h2>
                <p class="mt-1 text-sm text-[var(--muted)]">Ubah role pengguna dan hapus akun yang tidak valid.</p>
            </div>
            <span class="badge badge-muted">{{ $users->total() }} akun</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="surface-card overflow-hidden">
                <div class="border-b border-[var(--border)] px-6 py-4">
                    <p class="text-sm text-[var(--muted)]">Daftar akun dengan role dan identitas pengguna.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[var(--border)]">
                    <thead class="bg-[var(--cream)]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-[0.18em] text-[var(--muted)]">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-[0.18em] text-[var(--muted)]">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-extrabold uppercase tracking-[0.18em] text-[var(--muted)]">Role</th>
                        </tr>
                    </thead>
                        <tbody class="divide-y divide-[var(--border)] bg-white">
                            @foreach ($users as $user)
                                <tr class="hover:bg-[rgba(196,97,74,0.04)]">
                                    <td class="px-6 py-4 text-sm font-medium text-[var(--navy)]">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-sm text-[var(--muted)]">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-sm text-[var(--muted)]">{{ $user->role }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
