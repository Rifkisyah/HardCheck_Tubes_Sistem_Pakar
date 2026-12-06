@extends('layouts.app')

@section('title', 'Profil · HardCheck')

@section('content')
<section class="glass-card mx-auto max-w-xl rounded-[32px] p-7 sm:p-9">
    <div class="mb-5">
        <a class="clay-btn clay-btn-secondary h-11 px-5 text-sm" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
    <h1 class="text-3xl font-extrabold tracking-tight">Profil akun</h1>

    <form class="mt-7 space-y-5" method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <div>
            <label class="clay-label" for="name">Nama</label>
            <input class="clay-input clay-input-lg" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="email">Email</label>
            <input class="clay-input clay-input-lg" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div class="pt-2">
            <button class="clay-btn clay-btn-primary h-13 w-full px-7 text-base sm:w-auto" type="submit">Simpan profil</button>
        </div>
    </form>
</section>
@endsection
