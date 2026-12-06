@extends('layouts.app')

@section('title', 'Daftar · HardCheck')

@section('content')
<section class="glass-card mx-auto max-w-md rounded-[32px] p-7 sm:p-9">
    <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Mulai dengan aman</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Buat akun</h1>
    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Pendaftaran membuat akun pengguna. Akses admin diberikan secara terpisah dan tidak dapat dipilih di formulir ini.</p>

    <form class="mt-7 space-y-5" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div>
            <label class="clay-label" for="name">Nama</label>
            <input class="clay-input clay-input-lg" id="name" name="name" autocomplete="name" value="{{ old('name') }}" required>
            @error('name')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="email">Email</label>
            <input class="clay-input clay-input-lg" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
            @error('email')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="password">Kata sandi</label>
            <input class="clay-input clay-input-lg" id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="clay-label" for="password_confirmation">Ulangi kata sandi</label>
            <input class="clay-input clay-input-lg" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button class="clay-btn clay-btn-primary h-13 w-full text-base" type="submit">Buat akun</button>
    </form>

    <p class="mt-6 flex flex-wrap items-center gap-2 text-sm text-[#475569]">
        <span>Sudah punya akun?</span>
        <a class="clay-btn clay-btn-secondary h-11 px-4 text-sm text-[#0284C7]" href="{{ route('login') }}">Masuk</a>
    </p>
</section>
@endsection
