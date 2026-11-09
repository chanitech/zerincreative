/*
 | Zarin Creative – small progressive enhancements.
 | The site works fully without JavaScript; these only add polish.
 */

document.documentElement.classList.add('js');
window.__zarinReady = true;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Header: switch to a solid background once the page scrolls. */
function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;

    const update = () => header.setAttribute('data-scrolled', window.scrollY > 24 ? 'true' : 'false');
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* Mobile navigation overlay. */
function initMobileNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');
    if (!toggle || !panel) return;

    const setOpen = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        panel.toggleAttribute('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
        if (open) panel.querySelector('a')?.focus();
    };

    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    panel.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggle.focus();
        }
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
}

/* Fade/slide elements in as they enter the viewport. */
function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        items.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
    );

    items.forEach((item) => observer.observe(item));
}

/* Simple accessible lightbox for project galleries. */
function initLightbox() {
    const triggers = Array.from(document.querySelectorAll('[data-lightbox]'));
    const dialog = document.querySelector('[data-lightbox-dialog]');
    if (!triggers.length || !dialog || typeof dialog.showModal !== 'function') return;

    const image = dialog.querySelector('[data-lightbox-image]');
    const caption = dialog.querySelector('[data-lightbox-caption]');
    const counter = dialog.querySelector('[data-lightbox-counter]');
    let group = [];
    let index = 0;

    const render = () => {
        const current = group[index];
        image.src = current.href;
        image.alt = current.dataset.caption || '';
        caption.textContent = current.dataset.caption || '';
        counter.textContent = `${index + 1} / ${group.length}`;
        dialog.querySelectorAll('[data-lightbox-prev], [data-lightbox-next]').forEach((button) => {
            button.hidden = group.length < 2;
        });
    };

    const step = (delta) => {
        index = (index + delta + group.length) % group.length;
        render();
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            group = triggers.filter((item) => item.dataset.lightbox === trigger.dataset.lightbox);
            index = group.indexOf(trigger);
            render();
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => step(-1));
    dialog.querySelector('[data-lightbox-next]')?.addEventListener('click', () => step(1));
    dialog.querySelector('[data-lightbox-close]')?.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') step(-1);
        if (event.key === 'ArrowRight') step(1);
    });
}

initHeader();
initMobileNav();
initReveal();
initLightbox();
