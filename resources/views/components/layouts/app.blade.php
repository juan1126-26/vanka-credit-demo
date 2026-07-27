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
    <body class="min-h-screen bg-[#f7f8f4] text-[#17231f] antialiased">
        <header class="border-b border-[#d8ded2] bg-white/90">
            <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-5 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-md bg-[#123c35] text-sm font-bold text-white">VK</span>
                    <span>
                        <span class="block text-lg font-bold">VANKA</span>
                        <span class="block text-xs font-medium uppercase text-[#60736b]">Credito digital</span>
                    </span>
                </a>

                <nav class="flex flex-wrap gap-2 text-sm font-semibold">
                    <a class="rounded-md px-3 py-2 text-[#345149] hover:bg-[#e7ede5]" href="{{ route('applications.create') }}">Solicitar credito</a>
                    <a class="rounded-md px-3 py-2 text-[#345149] hover:bg-[#e7ede5]" href="{{ route('applications.mine') }}">Mis solicitudes</a>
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
