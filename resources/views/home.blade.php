<x-layouts.app title="VANKA - Credito digital">
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
        <div>
            <p class="mb-3 text-sm font-bold uppercase text-[#5e7c34]">Demo funcional</p>
            <h1 class="max-w-3xl text-4xl font-bold leading-tight text-[#123c35] sm:text-5xl">VANKA</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-[#4a5f58]">
                Solicitudes de credito con autoguardado, validacion de reglas y consulta de estado para solicitantes.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('applications.create') }}" class="inline-flex items-center justify-center rounded-md bg-[#123c35] px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-[#0d2e29]">
                    Solicitar credito
                </a>
                <a href="{{ route('applications.mine') }}" class="inline-flex items-center justify-center rounded-md border border-[#b8c4bc] bg-white px-5 py-3 text-sm font-bold text-[#123c35] hover:bg-[#eef2ec]">
                    Consultar solicitudes
                </a>
            </div>
        </div>

        <div class="rounded-lg border border-[#d7dfd5] bg-white p-6 shadow-sm">
            <div class="grid gap-4">
                <div class="rounded-md bg-[#edf6ef] p-5">
                    <p class="text-sm font-semibold text-[#5e7c34]">Tasa mensual fija</p>
                    <p class="mt-1 text-3xl font-bold text-[#123c35]">2%</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-md border border-[#d7dfd5] p-4">
                        <p class="text-sm text-[#60736b]">Persona natural</p>
                        <p class="mt-1 font-bold">$1.000.000 a $20.000.000</p>
                    </div>
                    <div class="rounded-md border border-[#d7dfd5] p-4">
                        <p class="text-sm text-[#60736b]">Persona juridica</p>
                        <p class="mt-1 font-bold">$1.000.000 a $80.000.000</p>
                    </div>
                </div>
                <div class="rounded-md border border-[#d7dfd5] p-4">
                    <p class="text-sm text-[#60736b]">Plazo disponible</p>
                    <p class="mt-1 font-bold">6 a 48 meses</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
