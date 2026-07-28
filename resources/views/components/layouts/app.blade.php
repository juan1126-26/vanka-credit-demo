<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'VANKA' }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f6f7f5] text-[#222629] antialiased">
        <header class="border-b border-[#e1e5df] bg-white/95 shadow-sm">
            <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-5 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-md bg-[#26332f] text-sm font-bold text-white">VK</span>
                    <span>
                        <span class="block text-lg font-bold text-[#222629]">VANKA</span>
                        <span class="block text-xs font-medium uppercase text-[#6b7370]">Credito digital</span>
                    </span>
                </a>

                <nav class="flex flex-wrap gap-2 text-sm font-semibold">
                    <a class="rounded-md px-3 py-2 text-[#37413d] hover:bg-[#f1f3f0]" href="{{ route('applications.create') }}">Solicitar credito</a>
                    @unless (request()->routeIs('login'))
                        <a class="rounded-md px-3 py-2 text-[#37413d] hover:bg-[#f1f3f0]" href="{{ route('applications.mine') }}">Mis solicitudes</a>
                        <a class="rounded-md bg-[#e9772e] px-4 py-2 font-bold text-white hover:bg-[#d96824]" href="{{ route('login') }}">Iniciar sesion</a>
                    @endunless
                </nav>
            </div>
        </header>

        <main>
            @if (session('status'))
                <div class="mx-auto mt-6 max-w-6xl px-4">
                    <div class="rounded-md border border-[#b8dccf] bg-[#ebfaf4] px-4 py-3 text-sm font-medium text-[#155044]">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
