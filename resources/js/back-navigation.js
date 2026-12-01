document.addEventListener('DOMContentLoaded', () => {
    const headerHeight = document.querySelector('header.sticky, nav.sticky')?.offsetHeight ?? 0;

    document.querySelectorAll('main a[href]').forEach((link) => {
        const label = link.textContent.trim().replace(/^←\s*/, '');
        if (!/^Back to\b/i.test(label) && !link.querySelector('[data-lucide="arrow-left"]')) {
            return;
        }

        const shortcut = document.createElement('a');
        shortcut.href = link.href;
        shortcut.textContent = '← ' + label;
        shortcut.className = 'fixed bottom-6 right-6 z-30 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-brand-700 shadow-md focus-visible:outline-2 focus-visible:outline-brand-700';
        shortcut.hidden = true;
        document.body.append(shortcut);

        const observer = new IntersectionObserver(([entry]) => {
            shortcut.hidden = entry.isIntersecting || entry.boundingClientRect.bottom > headerHeight;
        }, {
            rootMargin: '-' + headerHeight + 'px 0px 0px 0px',
        });
        observer.observe(link);
    });
});
