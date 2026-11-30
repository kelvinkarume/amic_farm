(function () {
    const key = 'amic-farm-theme';
    const root = document.documentElement;

    function apply(theme) {
        const dark = theme === 'dark';
        root.dataset.bsTheme = dark ? 'dark' : 'light';
        root.classList.toggle('dark', dark);
        root.classList.toggle('theme-dark', dark);
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
            button.setAttribute('title', dark ? 'Switch to light theme' : 'Switch to dark theme');
            const label = button.querySelector('[data-theme-label]');
            if (label) label.textContent = dark ? 'Switch to light mode' : 'Switch to dark mode';
        });
    }

    let saved = 'light';
    try { saved = localStorage.getItem(key) || 'light'; } catch (error) { /* Storage may be disabled. */ }
    apply(saved);
    document.addEventListener('DOMContentLoaded', function () { apply(saved); }, { once: true });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-theme-toggle]')) return;
        const next = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(key, next); } catch (error) { /* Theme still applies for this page. */ }
        apply(next);
        document.dispatchEvent(new CustomEvent('amic-theme-change', { detail: { theme: next } }));
    });
})();
