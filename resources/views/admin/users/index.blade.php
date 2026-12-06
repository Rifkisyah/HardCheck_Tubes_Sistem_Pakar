@extends('layouts.app')

@section('title', 'Akun pengguna · Admin')

@section('content')
<section class="space-y-7">
    <div>
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ route('admin.dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard admin</span>
        </a>
        <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Akun dan role</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">Role yang sah hanya `admin` dan `user`. Perubahan role meminta alasan, dicatat ke audit, dan admin tidak dapat menurunkan role sendiri atau admin terakhir.</p>
    </div>

    <form class="glass-card-dense grid gap-4 p-5 sm:p-6 sm:grid-cols-[minmax(0,1fr)_12rem_auto_auto] sm:items-end" method="GET" action="{{ route('admin.users.index') }}">
        <div>
            <label class="clay-label" for="user-search">Cari akun</label>
            <input class="clay-input" id="user-search" name="q" type="search" value="{{ $search }}" maxlength="100" placeholder="Nama atau email">
        </div>
        <div>
            <label class="clay-label" for="user-role-filter">Filter role</label>
            <select class="clay-input" id="user-role-filter" name="role">
                <option value="">Semua role</option>
                <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                <option value="user" @selected($roleFilter === 'user')>User</option>
            </select>
        </div>
        <button class="clay-btn clay-btn-primary h-12 px-5 text-sm" type="submit">Terapkan</button>
        <a class="clay-btn clay-btn-secondary h-12 px-5 text-sm" href="{{ route('admin.users.index') }}">Reset</a>
    </form>

    <div class="glass-card-dense overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="font-display bg-[#E5EEF5]/80 text-xs font-bold uppercase tracking-wider text-[#475569]">
                    <tr><th class="px-6 py-4">Akun</th><th class="px-6 py-4">Role</th><th class="px-6 py-4">Terdaftar</th><th class="px-6 py-4">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-white/70">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-display font-bold text-[#1E293B]">{{ $user->name }}</p>
                                <p class="mt-1 text-xs text-[#475569]">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <x-clay.badge :variant="$user->role === 'admin' ? 'accent' : 'neutral'">{{ $user->role }}</x-clay.badge>
                            </td>
                            <td class="px-6 py-4 text-[#475569]">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <button class="clay-btn clay-btn-secondary h-11 px-4 text-xs" type="button" data-modal-open="edit-user-role-{{ $user->id }}">
                                    <x-clay.icon name="edit" class="size-3.5" />
                                    <span>Ubah role</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-[#475569]" colspan="4">Tidak ada akun yang cocok dengan pencarian dan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-white/70 px-6 py-4">{{ $users->links() }}</div>
        @endif
    </div>

    @foreach ($users as $user)
        <x-clay.modal id="edit-user-role-{{ $user->id }}" size="sm" title="Ubah role akun" subtitle="{{ $user->name }} ({{ $user->email }})">
            <form class="space-y-5" method="POST" action="{{ route('admin.users.role.update', $user) }}">
                @csrf @method('PUT')
                <div>
                    <label class="clay-label" for="user-{{ $user->id }}-role">Role baru</label>
                    <select class="clay-input" id="user-{{ $user->id }}-role" name="role">
                        <option value="user" @selected($user->role === 'user')>user</option>
                        <option value="admin" @selected($user->role === 'admin')>admin</option>
                    </select>
                </div>
                <div>
                    <label class="clay-label" for="user-{{ $user->id }}-reason">Alasan perubahan</label>
                    <textarea class="clay-input min-h-24" id="user-{{ $user->id }}-reason" name="reason" placeholder="Jelaskan alasan perubahan untuk catatan audit" required></textarea>
                </div>
                <div class="flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5">
                    <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                    <button class="clay-btn clay-btn-primary h-11 px-6 text-sm" type="submit">
                        <x-clay.icon name="check" class="size-4" />
                        <span>Simpan role</span>
                    </button>
                </div>
            </form>
        </x-clay.modal>
    @endforeach
</section>
@endsection
