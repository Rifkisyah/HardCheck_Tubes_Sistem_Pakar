@extends('errors.layout')

@section('title', "{$title} · HardCheck")

@section('content')
<x-clay.card class="text-center sm:p-10">
    <p class="font-display text-sm font-bold uppercase tracking-[0.18em] text-[#0284C7]">{{ $statusCode }}</p>
    <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $title }}</h1>
    <p class="mx-auto mt-3 max-w-xl leading-relaxed text-[#475569]">{{ $message }}</p>
    <a class="clay-btn clay-btn-primary mx-auto mt-7 min-h-12 px-6" href="{{ route('home') }}">
        <span>Kembali ke halaman utama</span>
    </a>
</x-clay.card>
@endsection
