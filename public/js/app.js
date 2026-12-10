/* ==========================================================================
   BantuNet — small UI helpers (plain JavaScript, no build step)
   ========================================================================== */

/* Icons used by JavaScript (same Lucide drawings as <x-icon>) */
const ICON_ATTRS = 'width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
const ICONS = {
    loader: `<svg class="icon icon--spin" ${ICON_ATTRS}><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>`,
    sparkles: `<svg class="icon icon--brand" ${ICON_ATTRS}><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/></svg>`,
};

document.addEventListener('DOMContentLoaded', () => {

    /* 1. Flash toasts: hide after 5 seconds, or when × is clicked */
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const hide = () => {
            toast.classList.add('is-hiding');
            setTimeout(() => toast.remove(), 300);
        };
        toast.querySelector('[data-toast-close]')?.addEventListener('click', hide);
        setTimeout(hide, 5000);
    });

    /* 2. Open/close an element:  <button data-toggle="#sidebar"> */
    document.querySelectorAll('[data-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.dataset.toggle);
            if (!target) return;
            const isOpen = target.classList.toggle('is-open');
            button.setAttribute('aria-expanded', isOpen);
        });
    });

    /* 3. Show / hide password:  <button data-password-toggle="password"> */
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
        });
    });

    /* 4. Ask before dangerous actions:  <form data-confirm="Delete this?"> */
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    /* 5. Preview a chosen photo before uploading:  <input type="file" data-image-preview="image"> */
    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(`[data-image-preview-target="${input.dataset.imagePreview}"]`);
            const file = input.files[0];
            if (!preview || !file) return;
            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    });

    /* 6. Submit a filter form as soon as a dropdown changes:  <select data-autosubmit> */
    document.querySelectorAll('select[data-autosubmit]').forEach((select) => {
        select.addEventListener('change', () => select.form?.requestSubmit());
    });

    /* 7. Fill a field with example text:  <button data-fill="#about" data-text="..."> */
    document.querySelectorAll('[data-fill]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.dataset.fill);
            if (!target) return;
            target.value = button.dataset.text;
            target.focus();
        });
    });

    /* 8. Show a spinner + "working" label while a slow form submits:  <button data-loading-text="Matching..."> */
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-text]');
            if (!button) return;
            button.dataset.originalHtml = button.innerHTML;
            button.innerHTML = `${ICONS.loader} <span>${button.dataset.loadingText}</span>`;
            button.disabled = true;
        });
    });

    // Coming back with the browser's Back button: put the button back to normal
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        document.querySelectorAll('[data-loading-text][data-original-html]').forEach((button) => {
            button.innerHTML = button.dataset.originalHtml;
            button.disabled = false;
        });
    });

    /* 9. AI: suggest category & skills from the description
          <button data-ai-suggest="/npo/events/suggest-tags" data-output="#ai-suggest-result"> */
    document.querySelectorAll('[data-ai-suggest]').forEach((button) => {
        button.addEventListener('click', async () => {
            const form = button.closest('form');
            const output = document.querySelector(button.dataset.output);
            const originalLabel = button.innerHTML;

            button.disabled = true;
            button.innerHTML = `${ICONS.loader} Thinking…`;

            try {
                const response = await fetch(button.dataset.aiSuggest, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        title: form.querySelector('[name="title"]')?.value ?? '',
                        description: form.querySelector('[name="description"]')?.value ?? '',
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    throw new Error(firstError || data.message || 'Could not get suggestions.');
                }

                // Category
                const category = form.querySelector('[name="category_id"]');
                if (category) category.value = data.category.id;

                // Skills: tick the suggested ones (the NPO's own ticks are kept)
                form.querySelectorAll('input[name="skills[]"]').forEach((box) => {
                    box.closest('.check')?.classList.remove('is-suggested');
                });
                data.skills.forEach((skill) => {
                    const box = form.querySelector(`input[name="skills[]"][value="${skill.id}"]`);
                    if (!box) return;
                    box.checked = true;
                    box.closest('.check')?.classList.add('is-suggested');
                });

                output.textContent = `AI suggests: ${data.category.name} (${data.category.score}%) · `
                    + data.skills.map((s) => `${s.name} (${s.score}%)`).join(', ')
                    + '. Review and adjust before saving.';
                output.insertAdjacentHTML('afterbegin', `${ICONS.sparkles} `);
                output.className = 'ai-suggest__result is-success';
            } catch (error) {
                output.textContent = error.message;
                output.className = 'ai-suggest__result is-error';
            } finally {
                button.disabled = false;
                button.innerHTML = originalLabel;
            }
        });
    });

    /* 10. Live deadline countdown in the last 48 hours:  <span data-countdown="2026-12-10T23:59:59+08:00">
           Labels come from the page (English or BM):  data-countdown-days="Closes in :dd :hh"
           data-countdown-hours="Closes in :hh :mm"  data-countdown-closed="Applications closed" */
    const countdowns = document.querySelectorAll('[data-countdown]');

    const updateCountdowns = () => {
        countdowns.forEach((element) => {
            const label = element.querySelector('[data-countdown-text]') ?? element;
            const msLeft = new Date(element.dataset.countdown) - Date.now();

            if (msLeft <= 0) {
                label.textContent = element.dataset.countdownClosed || 'Applications closed';
                element.classList.remove('is-urgent');
                return;
            }

            const minutes = Math.floor(msLeft / 60000);
            const days = Math.floor(minutes / 1440);
            const hours = Math.floor((minutes % 1440) / 60);
            const mins = minutes % 60;

            const format = days > 0
                ? (element.dataset.countdownDays || 'Closes in :dd :hh')
                : (element.dataset.countdownHours || 'Closes in :hh :mm');

            label.textContent = format
                .replace(':d', days)
                .replace(':h', hours)
                .replace(':m', mins);
            element.classList.add('is-urgent');
        });
    };

    if (countdowns.length) {
        updateCountdowns();
        setInterval(updateCountdowns, 30000);
    }

    /* 11. Copy a link:  <button data-copy="https://..." data-copied="Link copied!"><span data-copy-label>Copy link</span></button>
           navigator.clipboard only works on HTTPS, so http://bantunet uses the older copy command. */
    const copyText = async (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(text);
                return;
            } catch {
                // Permission refused: fall through to the older way below
            }
        }

        const area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.append(area);
        area.select();
        const copied = document.execCommand('copy');
        area.remove();

        if (!copied) throw new Error('Copy failed');
    };

    document.querySelectorAll('[data-copy]').forEach((button) => {
        const label = button.querySelector('[data-copy-label]') ?? button;
        const original = label.textContent;

        button.addEventListener('click', async () => {
            try {
                await copyText(button.dataset.copy);
            } catch {
                window.prompt(button.dataset.copyPrompt || 'Copy this link:', button.dataset.copy);
                return;
            }

            label.textContent = button.dataset.copied || 'Link copied!';
            button.classList.add('is-copied');

            setTimeout(() => {
                label.textContent = original;
                button.classList.remove('is-copied');
            }, 2000);
        });
    });


    /* 12. Phone share sheet:  <button data-share data-share-title data-share-text data-share-url hidden>
           Shown only where the browser supports it (phones, on HTTPS). */
    if (navigator.share) {
        document.querySelectorAll('[data-share]').forEach((button) => {
            button.hidden = false;
            button.addEventListener('click', () => {
                navigator.share({
                    title: button.dataset.shareTitle,
                    text: button.dataset.shareText,
                    url: button.dataset.shareUrl,
                }).catch(() => {}); // closed without sharing
            });
        });
    }

    
    /* 13. Saved initiatives (bookmarks), kept in this browser only — no account, nothing on the server.
           Heart:        <button class="save-btn" data-save="12" aria-pressed="false">
           Header link:  <a data-saved-link data-msg-saved="..."> with <span data-saved-count>
           Saved page:   <div data-saved-page data-cards-url="/saved/cards"> */
    const SAVED_KEY = 'bantunet.saved';
    const MAX_SAVED = 50;                       // same as SavedCardsRequest::MAX_IDS
    let savedFallback = [];                     // used when the browser blocks localStorage
    const savedLink = document.querySelector('[data-saved-link]');
    const calmMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const readSaved = () => {
        try {
            const ids = JSON.parse(localStorage.getItem(SAVED_KEY) || '[]');
            return Array.isArray(ids) ? ids.map(Number).filter((id) => Number.isInteger(id) && id > 0) : [];
        } catch {
            return savedFallback;
        }
    };

    const refreshSaved = () => {
        const ids = readSaved();

        document.querySelectorAll('[data-save]').forEach((button) => {
            button.setAttribute('aria-pressed', ids.includes(Number(button.dataset.save)) ? 'true' : 'false');
        });

        document.querySelectorAll('[data-saved-count]').forEach((badge) => {
            badge.textContent = ids.length;
            badge.hidden = ids.length === 0;
        });
    };

    const writeSaved = (ids) => {
        savedFallback = ids;
        try { localStorage.setItem(SAVED_KEY, JSON.stringify(ids)); } catch { /* private mode: keep for this page only */ }
        refreshSaved();
    };

    let toastTimer;
    const savedToast = (message, withLink) => {
        if (!message) return;

        let toast = document.querySelector('.saved-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'saved-toast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }

        const text = document.createElement('span');
        text.textContent = message;
        toast.replaceChildren(text);

        if (withLink && savedLink && !document.querySelector('[data-saved-page]')) {
            const link = document.createElement('a');
            link.href = savedLink.href;
            link.textContent = savedLink.dataset.msgView;
            toast.append(link);
        }

        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3000);
    };

    // One listener for every heart, including cards added later on the Saved page.
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-save]');
        if (!button) return;

        const id = Number(button.dataset.save);
        const ids = readSaved();

        if (ids.includes(id)) {
            writeSaved(ids.filter((saved) => saved !== id));
            savedToast(savedLink?.dataset.msgRemoved, false);
            button.dispatchEvent(new CustomEvent('saved:removed', { bubbles: true }));
        } else if (ids.length >= MAX_SAVED) {
            savedToast(savedLink?.dataset.msgFull, true);
        } else {
            writeSaved([id, ...ids]);           // newest first
            savedToast(savedLink?.dataset.msgSaved, true);
        }
    });

    // Saved or removed in another tab → update this one too.
    window.addEventListener('storage', (event) => {
        if (event.key === SAVED_KEY) refreshSaved();
    });

    refreshSaved();

    // The Saved page: ask the server for fresh cards (dates, spots left) for the saved ids.
    const savedPage = document.querySelector('[data-saved-page]');
    if (savedPage) {
        const list = savedPage.querySelector('[data-saved-list]');
        const empty = savedPage.querySelector('[data-saved-empty]');
        const loading = savedPage.querySelector('[data-saved-loading]');
        const failed = savedPage.querySelector('[data-saved-error]');
        const clearAll = savedPage.querySelector('[data-saved-clear]');

        const showEmpty = () => {
            loading.hidden = true;
            list.replaceChildren();
            empty.hidden = false;
            clearAll.hidden = true;
        };

        const ids = readSaved();

        if (ids.length === 0) {
            showEmpty();
        } else {
            fetch(savedPage.dataset.cardsUrl + '?ids=' + ids.join(','), {
                headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            })
                .then((response) => (response.ok ? response.text() : Promise.reject(response.status)))
                .then((html) => {
                    loading.hidden = true;
                    list.innerHTML = html;

                    // Forget initiatives that were deleted or turned back into drafts.
                    const found = (list.firstElementChild?.dataset.foundIds || '').split(',').filter(Boolean).map(Number);
                    const kept = readSaved().filter((id) => found.includes(id));
                    if (kept.length !== readSaved().length) writeSaved(kept);

                    if (found.length === 0) return showEmpty();

                    clearAll.hidden = false;
                    refreshSaved();
                })
                .catch(() => {
                    loading.hidden = true;
                    failed.hidden = false;
                });
        }

        // Un-hearting a card on this page fades it out.
        savedPage.addEventListener('saved:removed', (event) => {
            const card = event.target.closest('.event-card');
            if (!card) return;

            card.classList.add('is-leaving');
            setTimeout(() => {
                const group = card.closest('[data-saved-group]');
                card.remove();
                if (group && !group.querySelector('.event-card')) group.remove();
                if (readSaved().length === 0) showEmpty();
            }, calmMotion ? 0 : 250);
        });

        clearAll.addEventListener('click', () => {
            if (!window.confirm(clearAll.dataset.confirm)) return;
            writeSaved([]);
            showEmpty();
        });
    }
});