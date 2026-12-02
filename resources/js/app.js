import './bootstrap';
import './portal-interactions';
import './seminar-form';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.css';

import Choices from 'choices.js';
import 'choices.js/public/assets/styles/choices.min.css';

import './job-skills';
import './admin-job-company';
import './back-navigation';
import { initVoiceJobSearch } from './job-voice-search';

window.Choices = Choices;

window.TomSelect = TomSelect;

window.Alpine = Alpine;

Alpine.plugin(collapse);
Alpine.start();

/* JOBPORTAL CONSISTENT LOCAL DATATABLE START */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-datatable-wrapper]').forEach((wrapper) => {
        const table = wrapper.querySelector('table[data-local-datatable]');
        const tbody = table?.querySelector('tbody');
        if (!table || !tbody) return;

        const rows = Array.from(tbody.querySelectorAll(':scope > tr'));
        if (!rows.length) return;

        // Build controls around the table without changing the page's Laravel filters.
        const toolbar = document.createElement('div');
        toolbar.className = 'mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between';
        toolbar.innerHTML = `
            <label class="flex items-center gap-2 text-sm text-slate-600">
                Show
                <select data-dt-length class="min-h-10 rounded-xl border border-slate-200 bg-white px-3 text-sm">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                entries
            </label>
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <span>Search</span>
                <input data-dt-search type="search" autocomplete="off" aria-label="Search table"
                    class="min-h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm sm:w-64"
                    placeholder="Type to search...">
            </div>`;
        wrapper.parentNode.insertBefore(toolbar, wrapper);

        const footer = document.createElement('div');
        footer.className = 'mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between';
        footer.innerHTML = `
            <p data-dt-info class="text-sm text-slate-500"></p>
            <div data-dt-pages class="flex flex-wrap items-center gap-1"></div>`;
        wrapper.parentNode.insertBefore(footer, wrapper.nextSibling);

        const search = toolbar.querySelector('[data-dt-search]');
        const microphone = wrapper.querySelector('[data-job-table-mic]');
        if (microphone) {
            const group = search.parentElement;
            group.dataset.voiceJobSearch = '';
            search.dataset.speechInput = '';
            group.append(microphone.content.cloneNode(true));
            initVoiceJobSearch(group);
            window.lucide?.createIcons();
        }
        const length = toolbar.querySelector('[data-dt-length]');
        const info = footer.querySelector('[data-dt-info]');
        const pages = footer.querySelector('[data-dt-pages]');
        let page = 1;
        let pageSize = 10;
        let sortIndex = -1;
        let sortDirection = 1;

        const text = (value) => (value ?? '').toString().toLocaleLowerCase().trim();

        function matches() {
            const term = text(search.value);
            let result = rows.filter((row) => !term || text(row.innerText).includes(term));

            if (sortIndex >= 0) {
                result = [...result].sort((a, b) => {
                    const av = text(a.children[sortIndex]?.innerText);
                    const bv = text(b.children[sortIndex]?.innerText);
                    return av.localeCompare(bv, undefined, { numeric: true, sensitivity: 'base' }) * sortDirection;
                });
            }
            return result;
        }

        function pageButton(label, target, disabled = false, active = false) {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;
            button.className =
                'min-w-9 rounded-xl border px-3 py-2 text-sm font-bold transition ' +
                (active
                    ? 'border-navy-950 bg-navy-950 text-white'
                    : disabled
                        ? 'cursor-not-allowed border-slate-200 bg-slate-50 text-slate-300'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50');
            if (!disabled) {
                button.addEventListener('click', () => {
                    page = target;
                    render();
                });
            }
            return button;
        }

        function render() {
            const result = matches();
            pageSize = Number(length.value || 10);
            const totalPages = Math.max(1, Math.ceil(result.length / pageSize));
            page = Math.min(Math.max(page, 1), totalPages);

            const from = (page - 1) * pageSize;
            const to = Math.min(from + pageSize, result.length);
            const visible = new Set(result.slice(from, to));

            result.forEach((row) => tbody.appendChild(row));

            rows.forEach((row) => row.classList.toggle('hidden', !visible.has(row)));

            info.textContent = result.length
                ? `Showing ${from + 1} to ${to} of ${result.length} entries`
                : 'Showing 0 to 0 of 0 entries';

            pages.innerHTML = '';
            pages.appendChild(pageButton('Previous', page - 1, page === 1));

            let first = Math.max(1, page - 2);
            let last = Math.min(totalPages, first + 4);
            first = Math.max(1, last - 4);

            for (let i = first; i <= last; i++) {
                pages.appendChild(pageButton(String(i), i, false, i === page));
            }
            pages.appendChild(pageButton('Next', page + 1, page === totalPages));
        }

        search.addEventListener('input', () => {
            page = 1;
            render();
        });
        length.addEventListener('change', () => {
            page = 1;
            render();
        });

        table.querySelectorAll('thead th').forEach((th, index) => {
            const label = text(th.innerText);
            if (!label || label === 'action' || label === 'actions') return;
            th.classList.add('cursor-pointer', 'select-none');
            th.title = 'Click to sort';
            th.addEventListener('click', () => {
                if (sortIndex === index) sortDirection *= -1;
                else {
                    sortIndex = index;
                    sortDirection = 1;
                }
                render();
            });
        });

        render();
    });
});
/* JOBPORTAL CONSISTENT LOCAL DATATABLE END */
