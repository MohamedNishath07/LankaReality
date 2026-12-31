(() => {
    const menu = document.getElementById('mobile-menu-btn');
    const panel = document.getElementById('mobile-menu');
    const closeMenu = () => menu.setAttribute('aria-expanded', 'false');
    menu.addEventListener('click', () => {
        menu.setAttribute('aria-expanded', String(menu.getAttribute('aria-expanded') !== 'true'));
    });
    document.addEventListener('click', event => {
        if (!panel.contains(event.target) && !menu.contains(event.target)) closeMenu();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
            closeMenu();
            menu.focus();
        }
    });
    document.addEventListener('focusin', event => {
        if (!panel.contains(event.target) && !menu.contains(event.target)) closeMenu();
    });
    panel.querySelectorAll('a').forEach(link => {
        if (link.origin === location.origin && link.pathname === location.pathname) {
            link.setAttribute('aria-current', 'page');
        }
    });

    const filters = document.querySelector('.mk-filters');
    if (filters) {
        const extra = document.getElementById('more-filters');
        const setOpen = open => {
            filters.setAttribute('aria-expanded', String(open));
            extra.hidden = !open;
        };
        setOpen(!extra.hidden);
        filters.addEventListener('click', () => setOpen(extra.hidden));
        extra.addEventListener('invalid', () => setOpen(true), true);
    }

    const ads = document.getElementById('homepage-ads');
    if (ads) {
        const viewer = ads.querySelector('dialog');
        const full = viewer.querySelector('img');
        const updateTimer = () => ads.dispatchEvent(new Event('ad:visibility'));
        ads.querySelector('.mk-expand').addEventListener('click', () => {
            const active = ads.querySelector(':scope > img:not([hidden])');
            full.src = active.src;
            full.alt = active.alt;
            viewer.showModal();
            updateTimer();
        });
        viewer.querySelector('button').addEventListener('click', () => viewer.close());
        viewer.addEventListener('close', updateTimer);
    }

    const photo = document.getElementById('listing-image');
    document.querySelectorAll('.mk-thumbs button').forEach(button => {
        button.addEventListener('click', () => {
            photo.src = button.querySelector('img').src;
            button.parentElement.querySelector('[aria-pressed="true"]')?.setAttribute('aria-pressed', 'false');
            button.setAttribute('aria-pressed', 'true');
        });
    });
})();
