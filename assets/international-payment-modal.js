(() => {
    const dialog = document.getElementById('intl-payment');
    const open = document.getElementById('intl-payment-open');
    if (!dialog || !open) return;

    const title = document.getElementById('intl-payment-title');
    const status = dialog.querySelector('[data-payment-copy-status]');

    open.addEventListener('click', () => {
        dialog.showModal();
        title.focus();
    });

    dialog.querySelector('[data-close-payment]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => open.focus());

    dialog.querySelectorAll('[data-copy-payment]').forEach((button) => {
        const value = button.previousElementSibling;
        button.addEventListener('click', async () => {
            status.textContent = '';
            try {
                await navigator.clipboard.writeText(value.dataset.copyValue ?? value.textContent.trim());
                status.textContent = `${button.dataset.copyPayment} copied.`;
            } catch {
                const selection = window.getSelection();
                const range = document.createRange();
                range.selectNodeContents(value);
                selection.removeAllRanges();
                selection.addRange(range);
                status.textContent = `${button.dataset.copyPayment} selected. Copy the highlighted text.`;
            }
        });
    });
})();
