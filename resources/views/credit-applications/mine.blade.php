<x-layouts.app title="Mis solicitudes - VANKA">
    <section class="mx-auto max-w-6xl px-4 py-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase text-[#5e7c34]">Consulta</p>
            <h1 class="mt-2 text-3xl font-bold text-[#123c35]">Mis solicitudes</h1>
            <p class="mt-2 max-w-2xl text-[#60736b]">Ingresa el mismo identificador usado en la solicitud para consultar tus creditos enviados o continuar un borrador.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-[#efb8b8] bg-[#fff1f1] p-4 text-sm text-[#8a1f1f]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('applications.lookup') }}" data-lookup-form class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
            @csrf
            <div class="grid gap-4 md:grid-cols-4">
                <label class="block">
                    <span class="text-sm font-semibold">Tipo</span>
                    <select name="person_type" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
                        <option value="natural" @selected(($lookup['person_type'] ?? 'natural') === 'natural')>Natural</option>
                        <option value="legal" @selected(($lookup['person_type'] ?? '') === 'legal')>Juridica</option>
                    </select>
                </label>
                <label class="block">
                    <span data-natural-label class="text-sm font-semibold">Documento</span>
                    <span data-legal-label class="hidden text-sm font-semibold">NIT</span>
                    <input name="document_number" value="{{ $lookup['document_number'] ?? '' }}" data-natural-identity class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
                    <input name="nit" value="{{ $lookup['nit'] ?? '' }}" data-legal-identity class="mt-1 hidden w-full rounded-md border border-[#cbd6ce] px-3 py-2">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold">Email</span>
                    <input name="email" type="email" value="{{ $lookup['email'] ?? '' }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
                </label>
                <div class="flex items-end">
                    <button class="w-full rounded-md bg-[#123c35] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#0d2e29]">Consultar</button>
                </div>
            </div>
        </form>

        @if ($searched)
            @if ($draft)
                <div class="mt-6 rounded-lg border border-[#d7dfd5] bg-[#f1f7ef] p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-bold text-[#5e7c34]">Borrador activo</p>
                            <p class="mt-1 text-[#345149]">Tienes una solicitud en progreso guardada en base de datos.</p>
                        </div>
                        <form method="POST" action="{{ route('applications.draft.continue') }}">
                            @csrf
                            <input type="hidden" name="person_type" value="{{ $lookup['person_type'] }}">
                            <input type="hidden" name="email" value="{{ $lookup['email'] }}">
                            <input type="hidden" name="document_number" value="{{ $lookup['document_number'] ?? '' }}">
                            <input type="hidden" name="nit" value="{{ $lookup['nit'] ?? '' }}">
                            <button class="rounded-md bg-[#123c35] px-4 py-2 text-sm font-bold text-white">Continuar solicitud</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="mt-6 overflow-hidden rounded-lg border border-[#d7dfd5] bg-white shadow-sm">
                <div class="border-b border-[#d7dfd5] px-5 py-4">
                    <h2 class="font-bold text-[#123c35]">Solicitudes enviadas</h2>
                </div>
                @if ($applications->isEmpty())
                    <p class="px-5 py-8 text-[#60736b]">No encontramos solicitudes enviadas con esos datos.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[860px] text-left text-sm">
                            <thead class="bg-[#f1f5ef] text-[#345149]">
                                <tr>
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Fecha</th>
                                    <th class="px-4 py-3">Tipo</th>
                                    <th class="px-4 py-3">Monto</th>
                                    <th class="px-4 py-3">Plazo</th>
                                    <th class="px-4 py-3">Cuota</th>
                                    <th class="px-4 py-3">Destino</th>
                                    <th class="px-4 py-3">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#edf1eb]">
                                @foreach ($applications as $application)
                                    <tr>
                                        <td class="px-4 py-3 font-semibold">#{{ $application->id }}</td>
                                        <td class="px-4 py-3">{{ $application->submitted_at?->format('Y-m-d') ?? $application->created_at->format('Y-m-d') }}</td>
                                        <td class="px-4 py-3">{{ $application->person_type->label() }}</td>
                                        <td class="px-4 py-3">${{ number_format($application->requested_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3">{{ $application->term_months }} meses</td>
                                        <td class="px-4 py-3">${{ number_format($application->estimated_monthly_payment, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3">{{ $application->credit_purpose }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-md bg-[#e9f5ef] px-2 py-1 text-xs font-bold text-[#155044]">{{ $application->status->label() }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </section>
</x-layouts.app>
