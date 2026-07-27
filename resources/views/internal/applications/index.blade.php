@php
    $money = fn ($amount) => '$'.number_format((int) $amount, 0, ',', '.');
    $applicantName = function ($application) {
        if ($application->person_type->value === 'natural') {
            return trim(($application->applicant->naturalProfile?->first_names ?? '').' '.($application->applicant->naturalProfile?->last_names ?? '')) ?: $application->applicant->document_number;
        }

        return $application->applicant->legalProfile?->business_name ?: $application->applicant->nit;
    };
@endphp

<x-internal.layout title="Solicitudes - Consola VANKA">
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase text-[#5e7c34]">Consola interna</p>
            <h1 class="mt-1 text-3xl font-bold text-[#123c35]">Solicitudes de credito</h1>
        </div>
    </div>

    <form method="GET" action="{{ route('internal.applications.index') }}" class="mb-6 rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
        <div class="grid gap-4 md:grid-cols-6">
            <label class="block">
                <span class="text-sm font-semibold">Estado</span>
                <select name="status" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
                    <option value="">Todos</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-sm font-semibold">Monto min</span>
                <input name="amount_min" type="number" value="{{ $filters['amount_min'] ?? '' }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
            </label>
            <label class="block">
                <span class="text-sm font-semibold">Monto max</span>
                <input name="amount_max" type="number" value="{{ $filters['amount_max'] ?? '' }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
            </label>
            <label class="block">
                <span class="text-sm font-semibold">Desde</span>
                <input name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
            </label>
            <label class="block">
                <span class="text-sm font-semibold">Hasta</span>
                <input name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2">
            </label>
            <div class="flex items-end gap-2">
                <button class="rounded-md bg-[#123c35] px-4 py-2.5 text-sm font-bold text-white">Filtrar</button>
                <a href="{{ route('internal.applications.index') }}" class="rounded-md border border-[#cbd6ce] px-4 py-2.5 text-sm font-bold text-[#123c35]">Limpiar</a>
            </div>
        </div>
    </form>

    <div class="overflow-hidden rounded-lg border border-[#d7dfd5] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-left text-sm">
                <thead class="bg-[#eef3eb] text-[#345149]">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Solicitante</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Monto</th>
                        <th class="px-4 py-3">Plazo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf1eb]">
                    @forelse ($applications as $application)
                        <tr>
                            <td class="px-4 py-3 font-bold">#{{ $application->id }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $applicantName($application) }}</p>
                                <p class="text-xs text-[#60736b]">{{ $application->applicant->email }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $application->person_type->label() }}</td>
                            <td class="px-4 py-3">{{ $money($application->requested_amount) }}</td>
                            <td class="px-4 py-3">{{ $application->term_months }} meses</td>
                            <td class="px-4 py-3">
                                <span class="rounded-md bg-[#e9f5ef] px-2 py-1 text-xs font-bold text-[#155044]">{{ $application->status->label() }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $application->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('internal.applications.show', $application) }}" class="rounded-md bg-[#123c35] px-3 py-2 text-xs font-bold text-white">Ver detalle</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-[#60736b]">No hay solicitudes para los filtros seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $applications->links() }}
    </div>
</x-internal.layout>
