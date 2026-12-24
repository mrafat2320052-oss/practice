document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-message-form]');
    const body = form?.querySelector('textarea[name="body"]');
    if (!form || !body) return;

    form.addEventListener('submit', event => {
        if (!body.value.trim()) {
            event.preventDefault();
            body.setCustomValidity('Enter a message before sending.');
            body.reportValidity();
            body.focus();
            return;
        }
        body.setCustomValidity('');
    });
    body.addEventListener('input', () => body.setCustomValidity(''));
});
