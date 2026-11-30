const PHONE_MESSAGE = 'Nomor WhatsApp / telepon hanya boleh berisi angka (boleh diawali +62 atau 08) sepanjang 10 sampai 14 digit.';

function isValidPhone(value) {
    const phone = value.replace(/[\s\-().]/g, '');
    const digits = phone.replace(/\D/g, '').length;

    return /^(?:\+62)?\d+$/.test(phone) && digits >= 10 && digits <= 14;
}

function labelOf(field) {
    return document.querySelector(`label[for="${field.id}"]`)?.textContent.replace('*', '').trim() ?? field.name;
}

function messageFor(field) {
    if (field.required && field.value.trim() === '') {
        return `${labelOf(field)} wajib diisi.`;
    }

    if (field.name === 'phone' && field.value !== '' && !isValidPhone(field.value)) {
        return PHONE_MESSAGE;
    }

    if (field.type === 'email' && field.value !== '' && !field.validity.valid) {
        return `${labelOf(field)} harus berupa alamat email yang valid.`;
    }

    return '';
}

function showError(field, message) {
    const error = document.getElementById(`${field.id}-error`);
    const described = (field.getAttribute('aria-describedby') ?? '').split(/\s+/).filter((id) => id && id !== error?.id);

    if (message) {
        described.push(error.id);
    }

    error.textContent = message;
    error.hidden = !message;
    field.setAttribute('aria-invalid', message ? 'true' : 'false');
    field.toggleAttribute('aria-describedby', described.length > 0);
    if (described.length) {
        field.setAttribute('aria-describedby', described.join(' '));
    }
}

export default (initialMode) => ({
    mode: initialMode,
    submitting: false,

    init() {
        this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());
    },

    select(mode) {
        this.mode = mode;
        const url = new URL(window.location.href);
        url.searchParams.set('jenis', mode);
        window.history.replaceState(null, '', url);
    },

    moveTab(event, mode) {
        event.preventDefault();
        this.select(mode);
        this.$nextTick(() => this.$root.querySelector(`#tab-${mode}`).focus());
    },

    fields() {
        return [...this.$root.querySelectorAll('form input[name], form select[name], form textarea[name]')]
            .filter((field) => !field.matches(':disabled') && field.type !== 'hidden' && field.name !== 'website');
    },

    validateField(field) {
        if (field.matches?.('input, select, textarea') && field.id) {
            showError(field, messageFor(field));
        }
    },

    clearError(field) {
        if (field.getAttribute?.('aria-invalid') === 'true' && messageFor(field) === '') {
            showError(field, '');
        }
    },

    validate(event) {
        const invalid = this.fields().filter((field) => {
            showError(field, messageFor(field));

            return messageFor(field) !== '';
        });

        if (invalid.length > 0) {
            event.preventDefault();
            invalid[0].focus();

            return;
        }

        this.submitting = true;
    },
});
