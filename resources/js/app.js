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
        window.clearTimeout(saveTimer);
        saveTimer = window.setTimeout(saveDraft, 700);
    };

    form.addEventListener('input', scheduleSave);
    form.addEventListener('change', scheduleSave);
    window.addEventListener('beforeunload', () => {
        if (hasIdentity()) {
            navigator.sendBeacon?.(form.dataset.draftUrl, new FormData(form));
        }
    });

    syncSections();
    refreshPayment();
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
});
