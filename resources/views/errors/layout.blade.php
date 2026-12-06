<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F4F1FA">
    <title>@yield('title', 'Terjadi kendala · HardCheck')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#F4F1FA] text-[#332F3A] antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-3xl flex-col justify-center px-4 py-12 sm:px-6">
        <a class="mx-auto mb-8 inline-flex items-center gap-3 rounded-2xl font-display text-lg font-black tracking-tight text-[#332F3A] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0284C7]" href="{{ route('home') }}">
            <span class="flex size-10 items-center justify-center rounded-2xl bg-gradient-to-br from-[#38BDF8] to-[#0D9488] text-white shadow-clayButton" aria-hidden="true">H</span>
            HardCheck
        </a>
        @yield('content')
    </main>
</body>
</html>
