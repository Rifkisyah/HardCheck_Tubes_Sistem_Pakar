@extends('layouts.app')

@section('title', 'Kata sandi baru · HardCheck')

@section('content')
<section class="glass-card mx-auto max-w-md rounded-[32px] p-7 sm:p-9">
    <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Keamanan akun</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Buat kata sandi baru</h1>

    <form class="mt-7 space-y-5" method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label class="clay-label" for="email">Email</label>
            <input class="clay-input clay-input-lg" id="email" name="email" type="email" value="{{ old('email', $email) }}" required>
            @error('email')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="password">Kata sandi baru</label>
            <input class="clay-input clay-input-lg" id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="password_confirmation">Ulangi kata sandi</label>
            <input class="clay-input clay-input-lg" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button class="clay-btn clay-btn-primary h-13 w-full text-base" type="submit">Simpan kata sandi</button>
    </form>
</section>
@endsection
