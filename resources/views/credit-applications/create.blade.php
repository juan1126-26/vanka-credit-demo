@php
    $applicant = $draft?->applicant;
    $natural = $applicant?->naturalProfile;
    $legal = $applicant?->legalProfile;
    $personType = old('person_type', $applicant?->person_type?->value ?? ($lookup['person_type'] ?? 'natural'));
    $email = old('email', $applicant?->email ?? ($lookup['email'] ?? ''));
    $documentNumber = old('document_number', $applicant?->document_number ?? ($lookup['document_number'] ?? ''));
    $nit = old('nit', $applicant?->nit ?? ($lookup['nit'] ?? ''));
    $amount = old('requested_amount', $draft?->requested_amount);
    $term = old('term_months', $draft?->term_months);
    $purpose = old('credit_purpose', $draft?->credit_purpose);
    $payment = $draft?->estimated_monthly_payment;
@endphp

<x-layouts.app title="Solicitar credito - VANKA">
    <section class="mx-auto max-w-6xl px-4 py-8">
        <div class="mb-8">
            <p class="text-sm font-bold uppercase text-[#5e7c34]">Solicitud de credito</p>
            <h1 class="mt-2 text-3xl font-bold text-[#123c35]">Completa tu solicitud</h1>
            <p class="mt-2 max-w-2xl text-[#60736b]">Tu progreso se guarda automaticamente cuando identifiquemos tu documento o NIT junto con tu email.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-[#efb8b8] bg-[#fff1f1] p-4 text-sm text-[#8a1f1f]">
                <p class="font-bold">Revisa los campos marcados.</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('applications.submit') }}" data-credit-form data-draft-url="{{ route('applications.draft.store') }}" class="grid gap-6 lg:grid-cols-[1fr_340px]">
            @csrf

            <div class="space-y-6">
                <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123c35]">Tipo de solicitante</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="rounded-md border border-[#cad6ce] p-4 has-[:checked]:border-[#123c35] has-[:checked]:bg-[#eef6f1]">
                            <input type="radio" name="person_type" value="natural" class="mr-2" @checked($personType === 'natural')>
                            <span class="font-semibold">Persona natural</span>
                        </label>
                        <label class="rounded-md border border-[#cad6ce] p-4 has-[:checked]:border-[#123c35] has-[:checked]:bg-[#eef6f1]">
                            <input type="radio" name="person_type" value="legal" class="mr-2" @checked($personType === 'legal')>
                            <span class="font-semibold">Persona juridica</span>
                        </label>
                    </div>
                </section>

                <section data-natural-section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123c35]">Datos personales</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold">Numero de documento *</span>
                            <input name="document_number" inputmode="numeric" pattern="[0-9]*" data-numeric data-error-target="document_number" value="{{ $documentNumber }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="document_number" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('document_number'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Email *</span>
                            <input name="email" type="email" required data-error-target="email" value="{{ $email }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="email" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('email'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Nombres *</span>
                            <input name="first_names" data-error-target="first_names" value="{{ old('first_names', $natural?->first_names) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="first_names" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('first_names'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Apellidos *</span>
                            <input name="last_names" data-error-target="last_names" value="{{ old('last_names', $natural?->last_names) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="last_names" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('last_names'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Fecha de nacimiento *</span>
                            <input name="birth_date" type="date" data-error-target="birth_date" value="{{ old('birth_date', $natural?->birth_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="birth_date" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('birth_date'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Telefono *</span>
                            <input name="phone" inputmode="numeric" pattern="[0-9]*" data-numeric data-error-target="phone" value="{{ old('phone', $natural?->phone ?? $legal?->phone) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="phone" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('phone'){{ $message }}@enderror</p>
                        </label>
                    </div>
                </section>

                <section data-legal-section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123c35]">Datos de la empresa</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold">NIT *</span>
                            <input name="nit" inputmode="numeric" pattern="[0-9]*" data-numeric data-error-target="nit" value="{{ $nit }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="nit" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('nit'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Email</span>
                            <input name="legal_email_display" type="email" value="{{ $email }}" data-email-mirror class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="text-sm font-semibold">Razon social *</span>
                            <input name="business_name" data-error-target="business_name" value="{{ old('business_name', $legal?->business_name) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="business_name" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('business_name'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Telefono *</span>
                            <input name="legal_phone_display" inputmode="numeric" pattern="[0-9]*" data-numeric data-phone-mirror value="{{ old('phone', $legal?->phone ?? $natural?->phone) }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                        </label>
                    </div>
                </section>

                <section class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123c35]">Condiciones del credito</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold">Monto solicitado *</span>
                            <input name="requested_amount" type="number" min="1000000" step="1000" required data-error-target="requested_amount" value="{{ $amount }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="requested_amount" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('requested_amount'){{ $message }}@enderror</p>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold">Plazo en meses *</span>
                            <input name="term_months" type="number" min="6" max="48" required data-error-target="term_months" value="{{ $term }}" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">
                            <p data-field-error="term_months" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('term_months'){{ $message }}@enderror</p>
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="text-sm font-semibold">Destino del credito *</span>
                            <textarea name="credit_purpose" rows="4" required data-error-target="credit_purpose" class="mt-1 w-full rounded-md border border-[#cbd6ce] px-3 py-2 focus:border-[#123c35] focus:outline-none">{{ $purpose }}</textarea>
                            <p data-field-error="credit_purpose" class="mt-1 text-xs font-semibold text-[#8a1f1f]">@error('credit_purpose'){{ $message }}@enderror</p>
                        </label>
                    </div>
                </section>
            </div>

            <aside class="lg:sticky lg:top-6 lg:self-start">
                <div class="rounded-lg border border-[#d7dfd5] bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-[#60736b]">Cuota mensual estimada</p>
                    <p data-payment-output class="mt-2 text-3xl font-bold text-[#123c35]">
                        {{ $payment ? '$'.number_format($payment, 0, ',', '.').' COP' : '$0 COP' }}
                    </p>
                    <p class="mt-2 text-sm text-[#60736b]">Calculada con tasa fija mensual del 2%.</p>

                    <div class="mt-5 rounded-md bg-[#f1f5ef] p-3 text-sm">
                        <span data-save-status class="font-semibold text-[#60736b]">Sin cambios recientes</span>
                    </div>

                    <button type="submit" class="mt-5 w-full rounded-md bg-[#123c35] px-5 py-3 text-sm font-bold text-white hover:bg-[#0d2e29]">
                        Enviar solicitud
                    </button>
                </div>
            </aside>
        </form>
    </section>
</x-layouts.app>
