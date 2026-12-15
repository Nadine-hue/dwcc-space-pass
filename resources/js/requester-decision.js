document.querySelectorAll('[data-requester-decision-dialog]').forEach((dialog) => {
    if (!(dialog instanceof HTMLDialogElement)) return;

    const action = dialog.dataset.requesterDecisionDialog;
    const opener = document.querySelector(`[data-requester-decision-open="${action}"]`);
    const password = dialog.querySelector('input[type="password"]');

    const open = () => {
        if (dialog.open) return;
        dialog.showModal();
        password?.focus();
    };

    opener?.addEventListener('click', open);
    dialog.querySelector('[data-requester-decision-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        const bounds = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right
            || event.clientY < bounds.top || event.clientY > bounds.bottom)) dialog.close();
    });
    dialog.addEventListener('close', () => {
        if (password) password.value = '';
        const checkbox = dialog.querySelector('input[type="checkbox"]');
        if (checkbox) checkbox.checked = false;
        opener?.focus();
    });

    if (dialog.hasAttribute('data-reopen-on-error')) open();
});
