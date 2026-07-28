<x-layouts.app title="VANKA - Credito digital">
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-14 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
        <div>
            <p class="mb-3 text-sm font-bold uppercase text-[#e9772e]">Credito digital para empresas y personas</p>
            <h1 class="max-w-3xl text-4xl font-bold leading-tight text-[#222629] sm:text-5xl">VANKA</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-[#56605c]">
                Solicita credito, guarda tu avance automaticamente y consulta el estado de tu solicitud en una experiencia simple y profesional.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('applications.create') }}" class="inline-flex items-center justify-center rounded-md bg-[#e9772e] px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-[#d96824]">
                    Solicitar credito
                </a>
                <a href="{{ route('applications.mine') }}" class="inline-flex items-center justify-center rounded-md border border-[#cfd6d2] bg-white px-5 py-3 text-sm font-bold text-[#26332f] hover:bg-[#f1f3f0]">
                    Consultar solicitudes
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md border border-[#26332f] bg-[#26332f] px-5 py-3 text-sm font-bold text-white hover:bg-[#1f2926]">
                    Iniciar sesion
                </a>
            </div>
        </div>

        <div class="rounded-lg border border-[#e1e5df] bg-white p-6 shadow-sm">
            <div class="grid gap-4">
                <div class="rounded-md bg-[#f7efe9] p-5">
                    <p class="text-sm font-semibold text-[#9b4d1f]">Tasa mensual fija</p>
                    <p class="mt-1 text-3xl font-bold text-[#222629]">2%</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-md border border-[#e1e5df] p-4">
                        <p class="text-sm text-[#6b7370]">Persona natural</p>
                        <p class="mt-1 font-bold">$1.000.000 a $20.000.000</p>
                    </div>
                    <div class="rounded-md border border-[#e1e5df] p-4">
                        <p class="text-sm text-[#6b7370]">Persona juridica</p>
                        <p class="mt-1 font-bold">$1.000.000 a $80.000.000</p>
                    </div>
                </div>
                <div class="rounded-md border border-[#e1e5df] p-4">
                    <p class="text-sm text-[#6b7370]">Flujo de solicitud</p>
                    <p class="mt-1 font-bold">Borrador, envio, revision interna y decision final.</p>
                </div>
                <div class="rounded-md border border-[#e1e5df] p-4">
                    <p class="text-sm text-[#6b7370]">Plazo disponible</p>
                    <p class="mt-1 font-bold">6 a 48 meses</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
