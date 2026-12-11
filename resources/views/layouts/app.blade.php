<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F1F6FA">
    <title>@yield('title', config('app.name', 'HardCheck'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F1F6FA] text-[#1E293B] antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="animate-clay-float absolute -left-[10%] -top-[10%] h-[62vh] w-[62vh] rounded-full bg-[#38BDF8]/22 blur-3xl"></div>
        <div class="animate-clay-float-delayed animation-delay-2000 absolute -right-[10%] top-[18%] h-[58vh] w-[58vh] rounded-full bg-[#2DD4BF]/20 blur-3xl"></div>
        <div class="animate-clay-float animation-delay-4000 absolute -bottom-[15%] left-[20%] h-[55vh] w-[55vh] rounded-full bg-[#0284C7]/12 blur-3xl"></div>
    </div>

    <header class="sticky top-0 z-40 px-4 pt-3 sm:px-6 sm:pt-4 lg:px-8">
        <div class="glass-nav mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 rounded-[28px] px-4 sm:h-20 sm:rounded-[36px] sm:px-8">
            <a href="{{ route('home') }}" class="font-display inline-flex min-h-11 shrink-0 items-center gap-3 rounded-[18px] px-1.5 font-extrabold leading-none tracking-tight text-[#1E293B] transition-transform duration-200 hover:-translate-y-0.5">
                <span class="clay-orb size-10 bg-gradient-to-br from-[#38BDF8] to-[#0284C7]" aria-hidden="true">
                    <x-clay.icon name="cpu" class="size-5" />
                </span>
                <span class="text-xl font-extrabold leading-none tracking-tight">HardCheck</span>
            </a>

            <nav class="hidden items-center gap-2 text-sm md:flex" aria-label="Navigasi utama">
                @auth
                    <a class="clay-btn clay-btn-ghost px-4 text-sm" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">Dashboard</a>
                    @unless (auth()->user()->isAdmin())
                        <a class="clay-btn clay-btn-ghost px-4 text-sm" href="{{ route('history.index') }}">Riwayat</a>
                    @endunless
                    @if (auth()->user()->isAdmin())
                        <details class="relative">
                            <summary class="clay-btn clay-btn-ghost cursor-pointer list-none px-4 text-sm">
                                <span>Kelola</span>
                                <x-clay.icon name="chevron-down" class="size-4 text-[#475569]" />
                            </summary>
                            <div class="glass-card-dense absolute right-0 z-20 mt-3 grid min-w-64 gap-1 rounded-[24px] p-3">
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.components.index') }}">Komponen</a>
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.damages.index') }}">Kerusakan</a>
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.symptoms.index') }}">Gejala</a>
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.forward-rules.index') }}">Aturan gejala</a>
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.solutions.index') }}">Solusi</a>
                                <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.users.index') }}">Akun dan role</a>
                            </div>
                        </details>
                    @endif
                    <a class="clay-btn clay-btn-ghost px-4 text-sm" href="{{ route('profile.edit') }}">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="clay-btn clay-btn-secondary px-5 text-sm" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="clay-btn clay-btn-ghost px-4 text-sm" href="{{ route('login') }}">Masuk</a>
                    <a class="clay-btn clay-btn-primary ml-1 px-5 text-sm" href="{{ route('register') }}">Buat akun</a>
                @endauth
            </nav>

            <details class="relative md:hidden">
                <summary class="clay-btn clay-btn-secondary cursor-pointer list-none px-4 text-sm">
                    <span>Menu</span>
                    <x-clay.icon name="chevron-down" class="size-4 text-[#475569]" />
                </summary>
                <nav class="glass-card-dense absolute right-0 z-20 mt-3 grid w-[min(19.5rem,calc(100vw-2rem))] gap-1.5 rounded-[28px] p-3" aria-label="Navigasi seluler">
                    @auth
                        <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">Dashboard</a>
                        @unless (auth()->user()->isAdmin())
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('history.index') }}">Riwayat konsultasi</a>
                        @endunless
                        @if (auth()->user()->isAdmin())
                            <div class="my-1 h-px bg-[#CBD5E1]/60"></div>
                            <p class="font-display px-4 py-1 text-xs font-bold uppercase tracking-widest text-[#475569]">Administrasi</p>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.components.index') }}">Komponen</a>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.damages.index') }}">Kerusakan</a>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.symptoms.index') }}">Gejala</a>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.forward-rules.index') }}">Aturan gejala</a>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.solutions.index') }}">Solusi</a>
                            <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('admin.users.index') }}">Akun dan role</a>
                        @endif
                        <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] transition-colors hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('profile.edit') }}">Profil</a>
                        <form class="mt-1 border-t border-[#CBD5E1]/60 pt-2" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="clay-btn clay-btn-secondary w-full justify-start px-4 text-sm" type="submit">Keluar</button>
                        </form>
                    @else
                        <a class="flex min-h-11 items-center rounded-[16px] px-4 py-2.5 font-medium text-[#1E293B] hover:bg-[#0284C7]/10 hover:text-[#0284C7]" href="{{ route('login') }}">Masuk</a>
                        <a class="clay-btn clay-btn-primary w-full px-4 text-sm" href="{{ route('register') }}">Buat akun</a>
                    @endauth
                </nav>
            </details>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">
        @if (session('status'))
            <x-clay.alert variant="success" role="status" class="mb-6">
                {{ session('status') }}
            </x-clay.alert>
        @endif
        @if ($errors->any())
            <x-clay.alert variant="danger" role="alert" class="mb-6">
                <p class="font-display font-bold text-[#1E293B]">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
            </x-clay.alert>
        @endif
        @yield('content')
    </main>

    <dialog id="clay-confirm-dialog" class="clay-modal clay-modal-sm" aria-labelledby="clay-confirm-title">
        <div class="p-6 sm:p-7">
            <div class="flex items-center gap-3.5">
                <span class="clay-orb size-11 shrink-0 bg-gradient-to-br from-amber-400 to-amber-600" aria-hidden="true">
                    <x-clay.icon name="alert-triangle" class="size-5" />
                </span>
                <h2 id="clay-confirm-title" class="font-display text-xl font-extrabold tracking-tight text-[#1E293B]" data-confirm-title-text>Konfirmasi tindakan</h2>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-[#475569]" data-confirm-message-text>Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-white/70 pt-5">
                <button class="clay-btn clay-btn-secondary h-11 px-5 text-sm" type="button" data-modal-close>Batal</button>
                <button class="clay-btn clay-btn-primary h-11 px-5 text-sm" type="button" data-confirm-accept>Ya, lanjutkan</button>
            </div>
        </div>
    </dialog>
</body>
</html>
