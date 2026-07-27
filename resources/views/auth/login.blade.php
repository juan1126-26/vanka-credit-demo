<x-layouts.app title="Ingreso interno - VANKA">
    <section class="mx-auto grid min-h-[calc(100vh-86px)] max-w-6xl place-items-center px-4 py-10">
        <form method="POST" action="{{ route('login.store') }}" class="w-full max-w-md rounded-lg border border-[#d7dfd5] bg-white p-6 shadow-sm">
            @csrf
            <div class="mb-6">
                <p class="text-sm font-bold uppercase text-[#5e7c34]">Consola interna</p>
                <h1 class="mt-2 text-2xl font-bold text-[#123c35]">Ingreso de analistas</h1>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-[#efb8b8] bg-[#fff1f1] p-3 text-sm text-[#8a1f1f]">
                    {{ $errors->first() }}
                </div>
            @endif

            <label class="block">
                <span class="text-sm font-semibold">Email</span>
                <input name="email" type="email" value="{{ old('email') }}" autofocus class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
            </label>

            <label class="mt-4 block">
                <span class="text-sm font-semibold">Contrasena</span>
                <input name="password" type="password" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
            </label>

            <label class="mt-4 flex items-center gap-2 text-sm text-[#60736b]">
                <input type="checkbox" name="remember" value="1" class="rounded border-[#cbd6ce]">
                Recordarme
            </label>

            <button class="mt-6 w-full rounded-md bg-[#123c35] px-5 py-3 text-sm font-bold text-white hover:bg-[#0d2e29]">
                Iniciar sesion
            </button>
        </form>
    </section>
</x-layouts.app>
