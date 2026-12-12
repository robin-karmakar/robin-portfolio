const form = document.getElementById('contact-form');

if (form) {
    const button = form.querySelector('[data-submit]');
    const label = button.querySelector('[data-label]');
    const spinner = button.querySelector('[data-spinner]');
    const arrow = button.querySelector('[data-arrow]');
    const status = document.getElementById('contact-status');

    const SUCCESS_CLASSES = ['border-gold/50', 'bg-gold/10', 'text-gold-light'];
    const ERROR_CLASSES = ['border-red-400/50', 'bg-red-400/10', 'text-red-300'];

    // Show or hide the loading state on the button
    function setLoading(loading) {
        button.disabled = loading;
        button.setAttribute('aria-busy', String(loading));
        label.textContent = loading ? 'Sending...' : 'Send Message';
        spinner.classList.toggle('hidden', !loading);
        arrow.classList.toggle('hidden', loading);
    }

    // Show a message box above the form
    function showStatus(message, type) {
        status.textContent = message;
        status.setAttribute('role', type === 'success' ? 'status' : 'alert');
        status.classList.remove('hidden', ...SUCCESS_CLASSES, ...ERROR_CLASSES);
        status.classList.add(...(type === 'success' ? SUCCESS_CLASSES : ERROR_CLASSES));
        status.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideStatus() {
        status.classList.add('hidden');
    }

    // Clear all field errors
    function clearErrors() {
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
    }

    // Show errors returned by Laravel validation: { name: ['...'], email: ['...'] }
    function showErrors(errors) {
        let firstField = null;

        Object.entries(errors).forEach(([name, messages]) => {
            const el = form.querySelector(`[data-error-for="${name}"]`);
            const input = form.elements[name];

            if (el) {
                el.textContent = messages[0];
                el.classList.remove('hidden');
            }
            if (input) {
                input.setAttribute('aria-invalid', 'true');
                firstField = firstField || input;
            }
        });

        if (firstField) firstField.focus();
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault(); // stop the normal page reload

        if (button.disabled) return; // ignore double clicks

        clearErrors();
        hideStatus();
        setLoading(true);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form), // includes the CSRF token
            });

            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                form.reset();
                showStatus(data.message || 'Thank you! Your message has been sent.', 'success');
            } else if (response.status === 422 && data.errors) {
                showErrors(data.errors);
                showStatus('Please fix the highlighted fields and try again.', 'error');
            } else if (response.status === 429) {
                showStatus('Too many attempts. Please wait a few minutes and try again.', 'error');
            } else if (response.status === 419) {
                showStatus('Your session expired. Please refresh the page and try again.', 'error');
            } else {
                showStatus(data.message || 'Sorry, something went wrong. Please try again.', 'error');
            }
        } catch (error) {
            // Network problem (offline, server stopped, etc.)
            showStatus('Could not reach the server. Please check your connection and try again.', 'error');
        } finally {
            setLoading(false);
        }
    });
}