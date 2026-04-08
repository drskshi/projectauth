function syncPasswordToggleButton(input, button) {
    const isText = input.type === 'text';
    button.setAttribute('aria-label', isText ? 'Hide password' : 'Show password');
    button.setAttribute('aria-pressed', isText ? 'true' : 'false');
    const showIcon = button.querySelector('[data-icon-show]');
    const hideIcon = button.querySelector('[data-icon-hide]');
    if (showIcon) showIcon.classList.toggle('hidden', isText);
    if (hideIcon) hideIcon.classList.toggle('hidden', !isText);
}

export function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const id = button.getAttribute('data-password-toggle');
        const input = id ? document.getElementById(id) : null;
        if (!input) {
            return;
        }
        button.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            syncPasswordToggleButton(input, button);
        });
        syncPasswordToggleButton(input, button);
    });
}

document.addEventListener('DOMContentLoaded', initPasswordToggles);
