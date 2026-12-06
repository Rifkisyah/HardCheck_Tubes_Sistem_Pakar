@extends('layouts.app')

@section('title', 'Lupa kata sandi · HardCheck')

@section('content')
<section class="glass-card mx-auto max-w-md rounded-[32px] p-7 sm:p-9">
    <div class="mb-5">
        <a class="clay-btn clay-btn-secondary h-11 px-4 text-sm" href="{{ route('login') }}">
            <x-clay.icon name="arrow-left" class="size-4" />
            <span>Kembali ke masuk</span>
        </a>
    </div>
    <p class="font-display text-xs font-bold uppercase tracking-widest text-[#0284C7]">Pemulihan akun</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Masukkan email akun Anda. Jika email terdaftar, instruksi pengaturan ulang akan dikirim.</p>

    <form class="mt-7 space-y-5" method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <label class="clay-label" for="email">Email</label>
            <input class="clay-input clay-input-lg" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
            @error('email')<p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
        <button class="clay-btn clay-btn-primary h-13 w-full text-base" type="submit">Kirim tautan</button>
    </form>
</section>
@endsection
