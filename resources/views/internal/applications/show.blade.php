@php
    use App\Enums\CreditApplicationStatus;

    $applicant = $application->applicant;
    $natural = $applicant->naturalProfile;
    $legal = $applicant->legalProfile;
    $isNatural = $application->person_type->value === 'natural';
    $isActionable = in_array($application->status, [CreditApplicationStatus::Received, CreditApplicationStatus::Analyzed], true);
    $money = fn ($amount) => $amount === null ? '-' : '$'.number_format((int) $amount, 0, ',', '.');
    $dateTime = fn ($date) => $date ? $date->format('Y-m-d H:i') : '-';
    $applicantName = $isNatural
        ? trim(($natural?->first_names ?? '').' '.($natural?->last_names ?? ''))
        : $legal?->business_name;
@endphp

<x-internal.layout title="Solicitud #{{ $application->id }} - Consola VANKA">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <a href="{{ route('internal.applications.index') }}" class="text-sm font-bold text-[#5e7c34] hover:text-[#123c35]">Volver al listado</a>
            <h1 class="mt-2 text-3xl font-bold text-[#123c35]">Solicitud #{{ $application->id }}</h1>
            <p class="mt-2 text-[#60736b]">Detalle completo para revision interna y gestion de decisiones.</p>
        </div>

        <div class="rounded-lg border border-[#d7dfd5] bg-white px-5 py-4 shadow-sm">
            <p class="text-xs font-bold uppercase text-[#60736b]">Estado actual</p>
            <p class="mt-2 text-2xl font-bold text-[#123c35]">{{ $application->status->label() }}</p>
            <p class="mt-1 text-sm text-[#60736b]">Actualizado {{ $dateTime($application->updated_at) }}</p>
        </div>
    </div>

    <div class="space-y-6">
            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase text-[#5e7c34]">Resumen</p>
                        <h2 class="mt-1 text-xl font-bold text-[#123c35]">Informacion de la solicitud</h2>
                    </div>
                    <span class="w-fit rounded-md bg-[#e9f5ef] px-3 py-1 text-xs font-bold text-[#155044]">{{ $application->status->label() }}</span>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Tipo</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $application->person_type->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Creada</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $dateTime($application->created_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Enviada</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $dateTime($application->submitted_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">URL directa</dt>
                        <dd class="mt-1 break-all text-sm font-bold text-[#17231f]">{{ route('internal.applications.show', $application) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <p class="text-sm font-bold uppercase text-[#5e7c34]">Solicitante</p>
                <h2 class="mt-1 text-xl font-bold text-[#123c35]">{{ $applicantName ?: 'Solicitante sin nombre completo' }}</h2>

                <dl class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Email</dt>
                        <dd class="mt-1 break-all font-bold text-[#17231f]">{{ $applicant->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">{{ $isNatural ? 'Documento' : 'NIT' }}</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $isNatural ? $applicant->document_number : $applicant->nit }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Telefono</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $isNatural ? ($natural?->phone ?? '-') : ($legal?->phone ?? '-') }}</dd>
                    </div>

                    @if ($isNatural)
                        <div>
                            <dt class="text-sm font-semibold text-[#60736b]">Nombres</dt>
                            <dd class="mt-1 font-bold text-[#17231f]">{{ $natural?->first_names ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-[#60736b]">Apellidos</dt>
                            <dd class="mt-1 font-bold text-[#17231f]">{{ $natural?->last_names ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-semibold text-[#60736b]">Fecha de nacimiento</dt>
                            <dd class="mt-1 font-bold text-[#17231f]">{{ $natural?->birth_date?->format('Y-m-d') ?? '-' }}</dd>
                        </div>
                    @else
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-semibold text-[#60736b]">Razon social</dt>
                            <dd class="mt-1 font-bold text-[#17231f]">{{ $legal?->business_name ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <p class="text-sm font-bold uppercase text-[#5e7c34]">Credito</p>
                <h2 class="mt-1 text-xl font-bold text-[#123c35]">Informacion financiera</h2>

                <dl class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Monto solicitado</dt>
                        <dd class="mt-1 text-lg font-bold text-[#17231f]">{{ $money($application->requested_amount) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Plazo solicitado</dt>
                        <dd class="mt-1 text-lg font-bold text-[#17231f]">{{ $application->term_months ?? '-' }} meses</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Cuota estimada</dt>
                        <dd class="mt-1 text-lg font-bold text-[#17231f]">{{ $money($application->estimated_monthly_payment) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Tasa base</dt>
                        <dd class="mt-1 text-lg font-bold text-[#17231f]">2% mensual</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <p class="text-sm font-semibold text-[#60736b]">Destino del credito</p>
                    <p class="mt-2 whitespace-pre-line rounded-md bg-[#f4f6f2] p-4 text-[#17231f]">{{ $application->credit_purpose }}</p>
                </div>
            </section>

            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <p class="text-sm font-bold uppercase text-[#5e7c34]">Decision</p>
                <h2 class="mt-1 text-xl font-bold text-[#123c35]">Decision del analista</h2>

                <dl class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Monto aprobado</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $money($application->approved_amount) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Plazo aprobado</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $application->approved_term_months ? $application->approved_term_months.' meses' : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Tasa aprobada</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $application->approved_monthly_rate ? $application->approved_monthly_rate.'% mensual' : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-semibold text-[#60736b]">Responsable</dt>
                        <dd class="mt-1 font-bold text-[#17231f]">{{ $application->decisionUser?->name ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <p class="text-sm font-semibold text-[#60736b]">Nota vigente</p>
                    <p class="mt-2 whitespace-pre-line rounded-md bg-[#f4f6f2] p-4 text-[#17231f]">{{ $application->analyst_note ?: 'Sin nota registrada.' }}</p>
                </div>
            </section>

            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase text-[#e9772e]">Acciones</p>
                        <h2 class="mt-1 text-xl font-bold text-[#123c35]">Decision del analista</h2>
                        <p class="mt-2 max-w-2xl text-sm text-[#60736b]">Selecciona una accion para registrar la decision y dejar trazabilidad en el historial.</p>
                    </div>
                    @unless ($isActionable)
                        <span class="rounded-md bg-[#f1f5ef] px-3 py-2 text-sm font-bold text-[#60736b]">Solicitud cerrada</span>
                    @endunless
                </div>

                @if ($isActionable)
                    <div data-action-tabs class="mt-5">
                        <div class="grid gap-2 sm:grid-cols-3">
                            <button type="button" data-action-tab="approve" class="rounded-md border border-[#cbd6ce] px-4 py-2.5 text-sm font-bold">Aprobar</button>
                            <button type="button" data-action-tab="info" class="rounded-md border border-[#cbd6ce] px-4 py-2.5 text-sm font-bold">Pedir informacion</button>
                            <button type="button" data-action-tab="reject" class="rounded-md border border-[#cbd6ce] px-4 py-2.5 text-sm font-bold">Rechazar</button>
                        </div>

                        <div data-action-panel="approve" class="mt-5 rounded-md border border-[#e1e5df] bg-[#fafbf9] p-4">
                            <form method="POST" action="{{ route('internal.applications.approve', $application) }}" class="grid gap-4 lg:grid-cols-3">
                                @csrf
                                <label class="block">
                                    <span class="text-sm font-semibold">Monto aprobado</span>
                                    <input name="approved_amount" type="number" min="1000000" step="1000" value="{{ old('approved_amount', $application->requested_amount) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                                </label>
                                <label class="block">
                                    <span class="text-sm font-semibold">Plazo aprobado</span>
                                    <input name="approved_term_months" type="number" min="6" max="48" value="{{ old('approved_term_months', $application->term_months) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                                </label>
                                <label class="block">
                                    <span class="text-sm font-semibold">Tasa aprobada mensual</span>
                                    <input name="approved_monthly_rate" type="number" min="0.01" max="99.99" step="0.01" value="{{ old('approved_monthly_rate', '2.00') }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                                </label>
                                <label class="block lg:col-span-3">
                                    <span class="text-sm font-semibold">Nota del analista</span>
                                    <textarea name="analyst_note" rows="3" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">{{ old('analyst_note') }}</textarea>
                                </label>
                                <div class="lg:col-span-3">
                                    <button class="rounded-md bg-[#23805b] px-5 py-3 text-sm font-bold text-white hover:bg-[#1d6b4c]">Confirmar aprobacion</button>
                                </div>
                            </form>
                        </div>

                        <div data-action-panel="info" class="mt-5 hidden rounded-md border border-[#e1e5df] bg-[#fafbf9] p-4">
                            <form method="POST" action="{{ route('internal.applications.request-information', $application) }}" class="space-y-4">
                                @csrf
                                <label class="block">
                                    <span class="text-sm font-semibold">Nota del analista</span>
                                    <textarea name="analyst_note" rows="3" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">{{ old('analyst_note') }}</textarea>
                                </label>
                                <button class="rounded-md bg-[#26332f] px-5 py-3 text-sm font-bold text-white hover:bg-[#1f2926]">Pedir mas informacion</button>
                            </form>
                        </div>

                        <div data-action-panel="reject" class="mt-5 hidden rounded-md border border-[#efb8b8] bg-[#fffafa] p-4">
                            <form method="POST" action="{{ route('internal.applications.reject', $application) }}" class="space-y-4">
                                @csrf
                                <label class="block">
                                    <span class="text-sm font-semibold">Nota del analista</span>
                                    <textarea name="analyst_note" rows="3" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">{{ old('analyst_note') }}</textarea>
                                </label>
                                <button class="rounded-md bg-[#8a1f1f] px-5 py-3 text-sm font-bold text-white hover:bg-[#6f1818]">Confirmar rechazo</button>
                            </form>
                        </div>
                    </div>
                @else
                    <p class="mt-5 rounded-md bg-[#f4f6f2] p-4 text-sm leading-6 text-[#60736b]">Las solicitudes aprobadas o rechazadas no pueden modificarse desde esta consola.</p>
                @endif
            </section>

            <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                <p class="text-sm font-bold uppercase text-[#5e7c34]">Historial</p>
                <h2 class="mt-1 text-xl font-bold text-[#123c35]">Cambios de estado</h2>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-[#eef3eb] text-[#345149]">
                            <tr>
                                <th class="px-4 py-3">Fecha</th>
                                <th class="px-4 py-3">Anterior</th>
                                <th class="px-4 py-3">Nuevo</th>
                                <th class="px-4 py-3">Usuario</th>
                                <th class="px-4 py-3">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#edf1eb]">
                            @forelse ($application->histories as $history)
                                <tr>
                                    <td class="px-4 py-3">{{ $dateTime($history->created_at) }}</td>
                                    <td class="px-4 py-3">{{ $history->previous_status->label() }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-md bg-[#e9f5ef] px-2 py-1 text-xs font-bold text-[#155044]">{{ $history->new_status->label() }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-semibold">{{ $history->user?->name ?? 'Usuario eliminado' }}</p>
                                        <p class="text-xs text-[#60736b]">{{ $history->user?->email }}</p>
                                    </td>
                                    <td class="px-4 py-3">{{ $history->note ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-[#60736b]">Esta solicitud aun no tiene cambios de estado registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
    </div>
</x-internal.layout>
