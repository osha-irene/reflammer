(function () {
    const dialog = document.querySelector('.rm-mail-dialog');
    if (!dialog || typeof dialog.showModal !== 'function' || typeof fetch !== 'function') return;

    const shell = dialog.closest('.rm-shell');
    const content = dialog.querySelector('[data-mail-content]');
    const fallback = dialog.querySelector('[data-mail-fallback]');
    let opener = null;
    let pending = null;

    function syncPublicRow(link, detail) {
        const waiting = link.querySelector('[data-mail-public-wait]');
        const body = detail.querySelector('.rm-content');
        if (!waiting || !body || !detail.hasAttribute('data-mail-public-read')) return;

        const characters = Array.from(body.innerText.trim());
        const preview = document.createElement('span');
        preview.className = 'rm-public-excerpt';
        preview.textContent = characters.slice(0, 120).join('') + (characters.length > 120 ? '…' : '');
        waiting.replaceWith(preview);

        const sender = detail.querySelector('.rm-detail-head .rm-meta');
        if (sender) {
            const label = document.createElement('span');
            label.className = 'rm-public-sender';
            label.textContent = sender.textContent;
            preview.after(label);
        }
        const row = link.closest('.rm-public-card');
        row?.classList.remove('is-pending');
        row?.classList.add('is-delivered');
    }

    shell.addEventListener('click', async event => {
        const link = event.target.closest('a[data-mail-open]');
        if (!link || event.defaultPrevented || event.button !== 0 ||
            event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const url = new URL(link.href);
        if (url.origin !== location.origin) return;
        event.preventDefault();
        if (dialog.open || pending) return;

        opener = link;
        fallback.href = url.href;
        fallback.hidden = true;
        content.textContent = '편지를 불러오는 중입니다.';
        dialog.showModal();
        document.documentElement.classList.add('rm-mail-modal-open');
        const request = new AbortController();
        pending = request;
        try {
            const response = await fetch(url, {
                headers: {'X-Reflammer-Mail-View': 'detail'},
                credentials: 'same-origin',
                cache: 'no-store',
                redirect: 'error',
                signal: request.signal
            });
            if (!response.ok || response.headers.get('X-Reflammer-Mail-View') !== 'detail') {
                throw new Error('Mail detail unavailable');
            }
            const markup = await response.text();
            if (!dialog.open || pending !== request) return;
            const detail = new DOMParser().parseFromString(markup, 'text/html').querySelector('[data-mail-detail]');
            if (!detail) throw new Error('Mail detail missing');
            content.replaceChildren(detail);
            content.scrollTop = 0;
            if (detail.hasAttribute('data-mail-read')) {
                const unread = link.closest('tr')?.querySelector('[data-mail-unread]');
                if (unread) unread.replaceWith(document.createTextNode('읽음'));
            }
            syncPublicRow(link, detail);
        } catch (error) {
            if (!dialog.open || pending !== request) return;
            content.textContent = '편지를 불러오지 못했습니다.';
            fallback.hidden = false;
        }
    });

    dialog.querySelectorAll('[data-mail-close]').forEach(button => {
        button.addEventListener('click', () => dialog.close());
    });
    dialog.addEventListener('close', () => {
        if (pending) pending.abort();
        pending = null;
        content.replaceChildren();
        document.documentElement.classList.remove('rm-mail-modal-open');
        if (opener?.isConnected) opener.focus({preventScroll: true});
        opener = null;
    });
})();
