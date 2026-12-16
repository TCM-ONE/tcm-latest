(() => {
    const dialog = document.getElementById('intl-payment');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const title = document.getElementById('intl-payment-title');
    const preview = dialog.querySelector('[data-payment-preview]');
    let trigger = null;
    let previewLoaded = false;

    document.querySelectorAll('#intl-payment-open, [data-open-payment]').forEach((button) => {
        button.addEventListener('click', async (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            trigger = button;
            dialog.showModal();
            title.focus();
            if (!preview || previewLoaded || preview.hasAttribute('aria-busy')) return;

            const message = preview.querySelector('[role="status"]');
            message.textContent = 'Loading bank details…';
            preview.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(preview.dataset.paymentPreview, { cache: 'no-store', redirect: 'error' });
                if (!response.ok) throw new Error('Could not load payment details.');
                preview.innerHTML = await response.text();
                previewLoaded = true;
            } catch {
                message.textContent = 'Bank details could not be loaded. Continue enrollment for help.';
            } finally {
                preview.removeAttribute('aria-busy');
            }
        });
    });

    dialog.querySelector('[data-close-payment]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => trigger?.focus());

    dialog.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy-payment]');
        if (!button) return;
        const status = dialog.querySelector('[data-payment-copy-status]');
        const value = button.previousElementSibling;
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
})();
