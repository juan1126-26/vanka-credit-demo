const money = new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    maximumFractionDigits: 0,
});

function calculatePayment(amount, months) {
    const principal = Number(amount);
    const term = Number(months);

    if (!principal || !term) {
        return 0;
    }

    const rate = 0.02;
    const factor = Math.pow(1 + rate, term);

    return Math.round(principal * ((rate * factor) / (factor - 1)));
}

function initCreditForm() {
    const form = document.querySelector('[data-credit-form]');

    if (!form) {
        return;
    }

    const naturalSection = form.querySelector('[data-natural-section]');
    const legalSection = form.querySelector('[data-legal-section]');
    const paymentOutput = form.querySelector('[data-payment-output]');
    const saveStatus = form.querySelector('[data-save-status]');
    const email = form.querySelector('[name="email"]');
    const emailMirror = form.querySelector('[data-email-mirror]');
    const phone = form.querySelector('[name="phone"]');
    const phoneMirror = form.querySelector('[data-phone-mirror]');
    let saveTimer = null;

    const personType = () => form.querySelector('[name="person_type"]:checked')?.value ?? 'natural';

    const syncSections = () => {
        const isNatural = personType() === 'natural';

        naturalSection.classList.toggle('hidden', !isNatural);
        legalSection.classList.toggle('hidden', isNatural);

        if (!isNatural) {
            email.value = emailMirror.value || email.value;
            phone.value = phoneMirror.value || phone.value;
        } else {
            emailMirror.value = email.value;
            phoneMirror.value = phone.value;
        }
    };

    const syncSharedFields = (event) => {
        if (event.target.matches('[data-numeric]')) {
            event.target.value = event.target.value.replace(/\D/g, '');
        }

        if (event.target === email) {
            emailMirror.value = email.value;
        }

        if (event.target === emailMirror) {
            email.value = emailMirror.value;
        }

        if (event.target === phone) {
            phoneMirror.value = phone.value;
        }

        if (event.target === phoneMirror) {
            phone.value = phoneMirror.value;
        }
    };

    const refreshPayment = () => {
        const amount = form.querySelector('[name="requested_amount"]').value;
        const months = form.querySelector('[name="term_months"]').value;
        const payment = calculatePayment(amount, months);
        paymentOutput.textContent = money.format(payment);
    };

    const setFieldError = (name, message) => {
        const output = form.querySelector(`[data-field-error="${name}"]`);
        const field = form.querySelector(`[data-error-target="${name}"]`);

        if (output) {
            output.textContent = message || '';
        }

        if (field) {
            field.classList.toggle('border-[#8a1f1f]', Boolean(message));
            field.classList.toggle('border-[#cbd6ce]', !message);
        }
    };

    const visibleValue = (name) => form.querySelector(`[name="${name}"]`)?.value.trim() ?? '';

    const validateCreditForm = () => {
        const type = personType();
        const amount = Number(visibleValue('requested_amount'));
        const months = Number(visibleValue('term_months'));
        const birthDate = visibleValue('birth_date');
        let valid = true;

        ['document_number', 'nit', 'email', 'first_names', 'last_names', 'birth_date', 'business_name', 'phone', 'requested_amount', 'term_months', 'credit_purpose'].forEach((name) => setFieldError(name, ''));

        if (!visibleValue('email')) {
            setFieldError('email', 'El correo electronico es obligatorio.');
            valid = false;
        }

        if (type === 'natural') {
            if (!visibleValue('document_number')) {
                setFieldError('document_number', 'El numero de documento es obligatorio.');
                valid = false;
            }

            if (!visibleValue('first_names')) {
                setFieldError('first_names', 'Los nombres son obligatorios.');
                valid = false;
            }

            if (!visibleValue('last_names')) {
                setFieldError('last_names', 'Los apellidos son obligatorios.');
                valid = false;
            }

            if (!birthDate) {
                setFieldError('birth_date', 'La fecha de nacimiento es obligatoria.');
                valid = false;
            } else {
                const eighteenthBirthday = new Date(birthDate);
                eighteenthBirthday.setFullYear(eighteenthBirthday.getFullYear() + 18);

                if (eighteenthBirthday > new Date()) {
                    setFieldError('birth_date', 'La persona natural debe tener minimo 18 anos.');
                    valid = false;
                }
            }
        } else {
            if (!visibleValue('nit')) {
                setFieldError('nit', 'El NIT es obligatorio.');
                valid = false;
            }

            if (!visibleValue('business_name')) {
                setFieldError('business_name', 'La razon social es obligatoria.');
                valid = false;
            }
        }

        if (!visibleValue('phone')) {
            setFieldError('phone', 'El telefono es obligatorio.');
            valid = false;
        }

        if (!amount) {
            setFieldError('requested_amount', 'El monto solicitado es obligatorio.');
            valid = false;
        } else if (amount < 1000000) {
            setFieldError('requested_amount', 'El monto minimo es $1.000.000 COP.');
            valid = false;
        } else if (type === 'natural' && amount > 20000000) {
            setFieldError('requested_amount', 'El monto maximo para persona natural es $20.000.000 COP.');
            valid = false;
        } else if (type === 'legal' && amount > 80000000) {
            setFieldError('requested_amount', 'El monto maximo para persona juridica es $80.000.000 COP.');
            valid = false;
        }

        if (!months) {
            setFieldError('term_months', 'El plazo es obligatorio.');
            valid = false;
        } else if (months < 6 || months > 48) {
            setFieldError('term_months', 'El plazo debe estar entre 6 y 48 meses.');
            valid = false;
        }

        if (!visibleValue('credit_purpose')) {
            setFieldError('credit_purpose', 'El destino del credito es obligatorio.');
            valid = false;
        }

        return valid;
    };

    const hasIdentity = () => {
        const type = personType();
        const currentEmail = email.value.trim();
        const identity = type === 'natural'
            ? form.querySelector('[name="document_number"]').value.trim()
            : form.querySelector('[name="nit"]').value.trim();

        return currentEmail.length > 0 && identity.length > 0;
    };

    const saveDraft = async () => {
        syncSections();
        refreshPayment();

        if (!hasIdentity()) {
            saveStatus.textContent = 'Ingresa identificacion y email para autoguardar';
            return;
        }

        saveStatus.textContent = 'Guardando...';

        try {
            const response = await fetch(form.dataset.draftUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
            });

            if (!response.ok) {
                throw new Error('Draft save failed');
            }

            const payload = await response.json();
            saveStatus.textContent = payload.saved_at ? `Guardado ${payload.saved_at}` : 'Guardado';

            if (payload.formatted_estimated_monthly_payment) {
                paymentOutput.textContent = payload.formatted_estimated_monthly_payment;
            }
        } catch (error) {
            saveStatus.textContent = 'Error al guardar';
        }
    };

    const scheduleSave = (event) => {
        syncSharedFields(event);
        syncSections();
        refreshPayment();
        validateCreditForm();
        window.clearTimeout(saveTimer);
        saveTimer = window.setTimeout(saveDraft, 700);
    };

    form.addEventListener('input', scheduleSave);
    form.addEventListener('change', scheduleSave);
    form.addEventListener('submit', (event) => {
        syncSections();

        if (!validateCreditForm()) {
            event.preventDefault();
        }
    });
    window.addEventListener('beforeunload', () => {
        if (hasIdentity()) {
            navigator.sendBeacon?.(form.dataset.draftUrl, new FormData(form));
        }
    });

    syncSections();
    refreshPayment();
}

function initInternalActionTabs() {
    const root = document.querySelector('[data-action-tabs]');

    if (!root) {
        return;
    }

    const buttons = [...root.querySelectorAll('[data-action-tab]')];
    const panels = [...root.querySelectorAll('[data-action-panel]')];

    const activate = (name) => {
        buttons.forEach((button) => {
            const active = button.dataset.actionTab === name;
            button.classList.toggle('bg-[#26332f]', active);
            button.classList.toggle('text-white', active);
            button.classList.toggle('bg-white', !active);
            button.classList.toggle('text-[#26332f]', !active);
        });

        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.actionPanel !== name));
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => activate(button.dataset.actionTab));
    });

    activate(buttons[0]?.dataset.actionTab ?? 'approve');
}

function initLookupForm() {
    const form = document.querySelector('[data-lookup-form]');

    if (!form) {
        return;
    }

    const select = form.querySelector('[name="person_type"]');
    const naturalInput = form.querySelector('[data-natural-identity]');
    const legalInput = form.querySelector('[data-legal-identity]');
    const naturalLabel = form.querySelector('[data-natural-label]');
    const legalLabel = form.querySelector('[data-legal-label]');

    const sync = () => {
        const isNatural = select.value === 'natural';
        naturalInput.classList.toggle('hidden', !isNatural);
        legalInput.classList.toggle('hidden', isNatural);
        naturalLabel.classList.toggle('hidden', !isNatural);
        legalLabel.classList.toggle('hidden', isNatural);
    };

    select.addEventListener('change', sync);
    sync();
}

document.addEventListener('DOMContentLoaded', () => {
    initCreditForm();
    initLookupForm();
    initInternalActionTabs();
});
