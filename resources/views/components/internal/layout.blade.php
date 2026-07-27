<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? 'Consola VANKA' }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f4f6f2] text-[#17231f]">
        <header class="border-b border-[#d8ded2] bg-[#123c35] text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('internal.applications.index') }}" class="grid h-10 w-10 place-items-center rounded-md bg-white text-sm font-bold text-[#123c35]">VK</a>
                    <div>
                        <p class="text-lg font-bold">Consola VANKA</p>
                        <p class="text-xs uppercase text-[#b8d0c7]">Gestion de solicitudes</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <a href="{{ route('internal.applications.index') }}" class="rounded-md px-3 py-2 font-semibold hover:bg-white/10">Solicitudes</a>
                    <span class="rounded-md bg-white/10 px-3 py-2">{{ auth()->user()->name }} · {{ auth()->user()->role?->label() }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-md bg-white px-3 py-2 font-bold text-[#123c35]">Cerrar sesion</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-[#b8dccf] bg-[#ebfaf4] px-4 py-3 text-sm font-medium text-[#155044]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-[#efb8b8] bg-[#fff1f1] px-4 py-3 text-sm text-[#8a1f1f]">
                    <p class="font-bold">No se pudo procesar la accion.</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
