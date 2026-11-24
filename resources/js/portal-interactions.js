document.addEventListener('DOMContentLoaded', () => {
    // Keep each role's navigation at the same position across full page visits.
    const sidebar = document.querySelector('aside nav');
    if (sidebar) {
        const role = sidebar.closest('aside').dataset.portalRole || location.pathname.split('/')[1];
        const key = `portal-sidebar-${role}`;
        try { sidebar.scrollTop = Number(sessionStorage.getItem(key) || 0); } catch {}
        sidebar.addEventListener('scroll', () => {
            try { sessionStorage.setItem(key, String(sidebar.scrollTop)); } catch {}
        }, { passive: true });
    }

    document.querySelectorAll('form').forEach((form) => {
        if (form.method.toLowerCase() !== 'get') return;
        let timer;
        const submit = () => {
            clearTimeout(timer);
            const page = form.querySelector('[name="page"]');
            if (page) page.remove();
            const active = document.activeElement;
            if (active?.name && form.contains(active)) {
                try { sessionStorage.setItem('portal-filter-focus', JSON.stringify({ path: location.pathname, name: active.name, position: active.selectionStart })); } catch {}
            }
            form.requestSubmit();
        };
        form.querySelectorAll('input[type="search"], input[type="text"], input:not([type])').forEach((input) => {
            input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(submit, 600); });
        });
        form.querySelectorAll('select, input[type="checkbox"], input[type="radio"], input[type="date"], input[type="number"]').forEach((input) => {
            if (!input.hasAttribute('onchange')) input.addEventListener('change', submit);
        });
    });
    try {
        const focus = JSON.parse(sessionStorage.getItem('portal-filter-focus') || 'null');
        sessionStorage.removeItem('portal-filter-focus');
        if (focus?.path === location.pathname) {
            const input = [...document.querySelectorAll('form input')].find((input) => input.name === focus.name && input.type !== 'hidden');
            input?.focus({ preventScroll: true });
            if (input && typeof focus.position === 'number') input.setSelectionRange(focus.position, focus.position);
        }
    } catch {}

    document.querySelectorAll('[data-save-job]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button');
            if (button.getAttribute('aria-pressed') === 'true') return;
            button.disabled = true;
            try {
                const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) throw new Error('Unable to save this job. Refresh the page and try again.');
                const result = await response.json();
                if (!result.saved) throw new Error('Unable to save this job. Please try again.');
                document.querySelectorAll('[data-save-job]').forEach((other) => {
                    if (other.dataset.jobId !== form.dataset.jobId) return;
                    const savedButton = other.querySelector('button');
                    savedButton.classList.remove('text-slate-400');
                    savedButton.classList.add('bg-brand-100', 'text-brand-700');
                    savedButton.setAttribute('aria-pressed', 'true');
                    savedButton.setAttribute('aria-label', 'Job saved');
                    savedButton.title = 'Job saved';
                    savedButton.querySelector('svg, i')?.classList.add('fill-current');
                });
            } catch (error) {
                let message = form.querySelector('[role="alert"]');
                if (!message) { message = document.createElement('p'); message.setAttribute('role', 'alert'); message.className = 'mt-2 max-w-40 text-xs text-rose-600'; form.append(message); }
                message.textContent = error.message;
            } finally { button.disabled = false; }
        });
    });

    const birthDate = document.querySelector('[data-birth-date]');
    const age = document.querySelector('[data-age]');
    const updateAge = () => {
        const birth = new Date(`${birthDate.value}T00:00:00`);
        const today = new Date();
        let years = today.getFullYear() - birth.getFullYear();
        if (today.getMonth() < birth.getMonth() || (today.getMonth() === birth.getMonth() && today.getDate() < birth.getDate())) years--;
        age.value = Number.isFinite(years) && years >= 0 ? years : '';
    };
    if (birthDate && age) { birthDate.addEventListener('change', updateAge); updateAge(); }
});
