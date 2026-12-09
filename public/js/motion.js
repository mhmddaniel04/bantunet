/* ==========================================================================
   BantuNet animations (plain JavaScript, no build step)
   Styles are in public/css/motion.css. Numbers (A1, A2...) match that file.
   Everything is skipped when the visitor has "Reduce motion" turned on.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isPrintPage = document.querySelector('.print-page') !== null;

    /* Runs `callback` once, the first time `element` scrolls into view */
    const onFirstView = (elements, callback, threshold = 0.2) => {
        if (!('IntersectionObserver' in window)) {
            elements.forEach(callback);
            return;
        }
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                observer.unobserve(entry.target);
                callback(entry.target);
            });
        }, { threshold });
        elements.forEach((element) => observer.observe(element));
    };

    const formatNumber = (value) => Math.round(value).toLocaleString('en-MY');


    /* A1. Fade up on scroll ------------------------------------------------- */
    const revealSelector = [
        '.section-head', '.section-title', '.event-card', '.match-card', '.category-tile',
        '.step', '.cta-band', '.stat', '.how-panel', '.summary-card', '.empty-state',
    ].join(',');

    if (!reduceMotion && !isPrintPage) {
        // Only things below the fold: what you see first is never hidden
        const below = [...document.querySelectorAll(revealSelector)]
            .filter((element) => element.getBoundingClientRect().top > window.innerHeight * 0.9)
            .filter((element) => !element.parentElement.closest(revealSelector));   // not inside another one

        below.forEach((element) => {
            // Stagger cards that sit side by side in the same grid
            const siblings = [...element.parentElement.children].filter((child) => child.matches(revealSelector));
            element.style.setProperty('--i', Math.min(siblings.indexOf(element) % 4, 3));
            element.classList.add('reveal');
        });

        onFirstView(below, (element) => element.classList.add('is-visible'), 0.12);
    }


    /* A2. Headline reveal, word by word:  <h1 data-split> --------------------- */
    document.querySelectorAll('[data-split]').forEach((heading) => {
        if (!reduceMotion) {
            let index = 0;
            const splitNode = (node) => {
                [...node.childNodes].forEach((child) => {
                    if (child.nodeType === Node.TEXT_NODE) {
                        const parts = child.textContent.split(/(\s+)/);
                        const fragment = document.createDocumentFragment();
                        parts.forEach((part) => {
                            if (part.trim() === '') {
                                fragment.append(part);
                                return;
                            }
                            const word = document.createElement('span');
                            word.className = 'split-word';
                            word.style.setProperty('--w', index++);
                            word.textContent = part;
                            fragment.append(word);
                        });
                        child.replaceWith(fragment);
                    } else if (child.nodeType === Node.ELEMENT_NODE) {
                        splitNode(child);   // keeps <em> etc.
                    }
                });
            };
            heading.setAttribute('aria-label', heading.textContent.trim());
            splitNode(heading);
        }
        heading.classList.add('is-split');
    });


    /* A3. Number count-up:  <p data-count="243"> ----------------------------- */
    const counters = [...document.querySelectorAll('[data-count]')]
        .filter((element) => Number.isInteger(Number(element.dataset.count)));

    if (!reduceMotion && !isPrintPage) {
        counters.forEach((element) => { element.textContent = '0'; });

        onFirstView(counters, (element) => {
            const target = Number(element.dataset.count) || 0;
            const duration = 1400;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);   // fast, then slows down
                element.textContent = formatNumber(target * eased);
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }, 0.4);
    }


    /* A5. Match score ring fills when visible:  <div class="score-ring" data-ring="92"> */
    const rings = [...document.querySelectorAll('[data-ring]')];

    if (!reduceMotion) {
        rings.forEach((ring) => ring.classList.add('is-empty'));
        // Two frames later, so the browser has drawn the empty ring first
        onFirstView(rings, (ring) => requestAnimationFrame(() => requestAnimationFrame(() => {
            ring.classList.remove('is-empty');
        })), 0.4);
    }


    /* A6. AI thinking skeleton:  <form data-ai-loading="#ai-loading"> -------- */
    document.querySelectorAll('form[data-ai-loading]').forEach((form) => {
        const overlay = document.querySelector(form.dataset.aiLoading);
        if (!overlay) return;

        const label = overlay.querySelector('[data-ai-messages]');
        const messages = label ? label.dataset.aiMessages.split('|') : [];
        let timer;

        form.addEventListener('submit', () => {
            if (!form.checkValidity()) return;
            overlay.hidden = false;

            let index = 0;
            clearInterval(timer);
            timer = setInterval(() => {
                if (!label || index >= messages.length - 1) return;
                index++;
                label.textContent = messages[index];
                // restart the small fade on each new message
                label.style.animation = 'none';
                void label.offsetWidth;
                label.style.animation = '';
            }, 1600);
        });

        // Back button: hide the loading screen again
        window.addEventListener('pageshow', (event) => {
            if (!event.persisted) return;
            overlay.hidden = true;
            clearInterval(timer);
            if (label && messages.length) label.textContent = messages[0];
        });
    });

    if (isPrintPage) return;   // nothing below is needed on print pages


    /* A10. Scroll progress bar, A11. back-to-top button, A13. header shadow --- */
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    progressBar.setAttribute('aria-hidden', 'true');
    document.body.append(progressBar);

    const toTop = document.createElement('button');
    toTop.type = 'button';
    toTop.className = 'to-top';
    toTop.setAttribute('aria-label', 'Back to top');
    toTop.innerHTML = '<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>';
    toTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
    document.body.append(toTop);

    const header = document.querySelector('.site-header');
    let ticking = false;

    const onScroll = () => {
        const scrolled = window.scrollY;
        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;

        progressBar.style.setProperty('--progress', maxScroll > 0 ? (scrolled / maxScroll).toFixed(4) : 0);
        toTop.classList.toggle('is-shown', scrolled > 600);
        header?.classList.toggle('is-scrolled', scrolled > 8);
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(onScroll);
    }, { passive: true });
    onScroll();


    /* A14. Button ripple ------------------------------------------------------ */
    if (!reduceMotion) {
        document.addEventListener('pointerdown', (event) => {
            const button = event.target.closest('.btn');
            if (!button || button.disabled) return;

            const box = button.getBoundingClientRect();
            const size = Math.max(box.width, box.height);
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${event.clientX - box.left - size / 2}px`;
            ripple.style.top = `${event.clientY - box.top - size / 2}px`;
            button.append(ripple);
            ripple.addEventListener('animationend', () => ripple.remove());
        });
    }
});