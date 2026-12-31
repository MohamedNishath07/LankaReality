(() => {
    const toggle = document.getElementById('admin-menu-toggle');
    if (toggle) {
        const sidebar = document.querySelector('.ad-sidebar');
        function setMenu(open) {
            sidebar.classList.toggle('ad-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        }
        toggle.addEventListener('click', () => setMenu(!sidebar.classList.contains('ad-open')));
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && sidebar.classList.contains('ad-open')) {
                setMenu(false);
                toggle.focus();
            }
        });
        const dismiss = event => {
            if (!sidebar.contains(event.target)) setMenu(false);
        };
        document.addEventListener('click', dismiss);
        document.addEventListener('focusin', dismiss);
        matchMedia('(min-width: 1024px)').addEventListener('change', () => setMenu(false));
    }

    document.querySelectorAll('[data-admin-jump]').forEach(select => {
        const headings = [...select.form.querySelectorAll('h2, h3')];
        headings.forEach((heading, index) => {
            select.add(new Option(heading.textContent.trim(), index));
        });
        select.addEventListener('change', () => {
            const heading = headings[select.value];
            if (!heading) return;
            heading.tabIndex = -1;
            heading.focus({ preventScroll: true });
            heading.scrollIntoView({ block: 'start' });
            select.value = '';
        });
    });

    // Older form sections put labels next to inputs without associating them.
    document.querySelectorAll('#admin-main label:not([for])').forEach((label, index) => {
        if (label.control) return;
        const input = label.parentElement.querySelector('input:not([type=hidden]), select, textarea');
        if (!input || input.labels.length) return;
        input.id ||= 'admin-control-' + index;
        label.htmlFor = input.id;
    });
})();
