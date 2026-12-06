@extends('layouts.app')

@section('title', 'Masuk · HardCheck')

@section('content')
<section class="glass-card mx-auto max-w-md rounded-[32px] p-7 sm:p-9">
    <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Akun HardCheck</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Masuk ke akun</h1>
    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Lanjutkan konsultasi dan lihat riwayat diagnosis indikatif Anda.</p>

    <form class="mt-7 space-y-5" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div>
            <label class="clay-label" for="email">Email</label>
            <input class="clay-input clay-input-lg" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
            @error('email')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="password">Kata sandi</label>
            <input class="clay-input clay-input-lg" id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label class="clay-check-pill">
                <input class="size-4 rounded border-0 bg-[#E5EEF5] text-[#0284C7] shadow-clayPressed focus:ring-[#0284C7]" type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </label>
            <a class="clay-btn clay-btn-ghost h-11 px-3 text-sm text-[#0284C7]" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>
        <button class="clay-btn clay-btn-primary h-13 w-full text-base" type="submit">Masuk</button>
    </form>

    <p class="mt-6 flex flex-wrap items-center gap-2 text-sm text-[#475569]">
        <span>Belum punya akun?</span>
        <a class="clay-btn clay-btn-secondary h-11 px-4 text-sm text-[#0284C7]" href="{{ route('register') }}">Daftar</a>
    </p>
</section>
@endsection
