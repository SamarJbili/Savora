/* Savora — admin dashboard scripts (frontend demo, no backend) */
(function () {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];

    window.showToast = function (message, type = 'success') {
        const el = document.createElement('div');
        el.className = `toast align-items-center text-bg-${type} border-0`;
        el.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
        $('#toastArea').appendChild(el);
        new bootstrap.Toast(el, { delay: 3000 }).show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    };

    // Sidebar (mobile)
    const sb = $('#sidebar'), bd = $('#sidebarBackdrop');
    const toggle = (open) => { sb.classList.toggle('open', open); bd.classList.toggle('show', open); };
    $('#sidebarToggle')?.addEventListener('click', () => toggle(!sb.classList.contains('open')));
    bd?.addEventListener('click', () => toggle(false));

    // ---------------- Data tables: search + filters + pagination ----------------
    $$('[data-datatable]').forEach((box) => {
        const tbody = $('tbody', box);
        const size = +box.dataset.pageSize || 8;
        const search = $('[data-dt-search]', box);
        const filters = $$('[data-dt-filter]', box);
        const dates = $$('[data-dt-date]', box);
        const info = $('[data-dt-info]', box), pager = $('[data-dt-pager]', box);
        let page = 1;

        const cellVal = (row, i) => { const c = row.cells[i]; return (c?.dataset.value ?? c?.textContent ?? '').trim().toLowerCase(); };
        const rows = () => $$('tr[data-row]', tbody);

        function render() {
            const q = (search?.value || '').toLowerCase();
            const matched = rows().filter((r) => {
                if (q && !r.textContent.toLowerCase().includes(q)) return false;
                if (!filters.every((f) => !f.value || cellVal(r, +f.dataset.dtFilter) === f.value.toLowerCase())) return false;
                return dates.every((d) => !d.value || cellVal(r, +d.dataset.dtDate) === d.value);
            });
            const pages = Math.max(1, Math.ceil(matched.length / size));
            page = Math.min(page, pages);
            rows().forEach((r) => (r.style.display = 'none'));
            matched.slice((page - 1) * size, page * size).forEach((r) => (r.style.display = ''));
            $('.empty-row', tbody)?.remove();
            if (!matched.length) tbody.insertAdjacentHTML('beforeend', `<tr class="empty-row"><td colspan="${$('thead tr', box).cells.length}"><i class="fa-regular fa-folder-open fs-3 d-block mb-2"></i>No results found</td></tr>`);
            if (info) info.textContent = matched.length ? `Showing ${(page - 1) * size + 1}–${Math.min(page * size, matched.length)} of ${matched.length}` : 'No entries';
            if (pager) {
                const li = (label, p, cls = '') => `<li class="page-item ${cls}"><a class="page-link" href="#" data-p="${p}">${label}</a></li>`;
                let h = li('&laquo;', page - 1, page === 1 ? 'disabled' : '');
                for (let i = 1; i <= pages; i++) h += li(i, i, i === page ? 'active' : '');
                pager.innerHTML = h + li('&raquo;', page + 1, page === pages ? 'disabled' : '');
            }
        }
        search?.addEventListener('input', () => { page = 1; render(); });
        [...filters, ...dates].forEach((f) => f.addEventListener('input', () => { page = 1; render(); }));
        $('[data-dt-reset]', box)?.addEventListener('click', () => { [search, ...filters, ...dates].forEach((f) => f && (f.value = '')); page = 1; render(); });
        pager?.addEventListener('click', (e) => { e.preventDefault(); const a = e.target.closest('[data-p]'); if (!a || a.parentElement.classList.contains('disabled')) return; page = +a.dataset.p; render(); });
        box.addEventListener('dt:refresh', render);
        render();
    });

    // ---------------- Delete flow ----------------
    const delEl = $('#deleteModal');
    if (delEl) {
        const modal = new bootstrap.Modal(delEl);
        let row = null;
        document.addEventListener('click', (e) => {
            const b = e.target.closest('[data-delete]'); if (!b) return;
            row = b.closest('[data-row]'); $('#deleteName').textContent = b.dataset.name || 'This item';
            modal.show();
        });
        $('#deleteConfirm').addEventListener('click', () => {
            const box = row?.closest('[data-datatable]'); row?.remove(); modal.hide();
            box?.dispatchEvent(new Event('dt:refresh'));
            showToast('Deleted successfully (demo).', 'secondary');
        });
    }

    // ---------------- Reservation status actions ----------------
    const labels = { confirm: 'confirmed', reject: 'rejected', cancel: 'cancelled' };
    document.addEventListener('click', (e) => {
        const b = e.target.closest('[data-action]'); if (!b || !labels[b.dataset.action]) return;
        e.preventDefault();
        const scope = b.closest('[data-row]') || b.closest('[data-status-scope]');
        const status = labels[b.dataset.action];
        $$('[data-status-badge]', scope).forEach((x) => { x.className = `badge-soft badge-${status}`; x.textContent = status; });
        const cell = $('[data-status-cell]', scope); if (cell) cell.dataset.value = status;
        showToast(`Reservation ${status}.`, status === 'confirmed' ? 'success' : 'secondary');
    });

    // ---------------- Generic switches (availability / account active) ----------------
    document.addEventListener('change', (e) => {
        const sw = e.target.closest('[data-switch]'); if (!sw) return;
        const row = sw.closest('[data-row]');
        const val = sw.checked ? sw.dataset.on : sw.dataset.off;
        const cell = sw.closest('td'); if (cell) cell.dataset.value = val;
        const label = $('[data-switch-label]', row || document); if (label) label.textContent = val;
        showToast(`Status changed to “${val}”.`);
    });

    // ---------------- Modal prefill (add / edit) ----------------
    $$('[data-fill-modal]').forEach((modalEl) => {
        modalEl.addEventListener('show.bs.modal', (ev) => {
            const form = $('form', modalEl); form.reset();
            const d = ev.relatedTarget?.dataset.fill ? JSON.parse(ev.relatedTarget.dataset.fill) : null;
            $('.modal-title', modalEl).textContent = d ? modalEl.dataset.editTitle : modalEl.dataset.addTitle;
            if (d) Object.entries(d).forEach(([k, v]) => { const f = form.elements[k]; if (!f) return; f.type === 'checkbox' ? (f.checked = !!v) : (f.value = v); });
        });
    });

    // ---------------- Image preview ----------------
    $$('input[type=file][data-preview]').forEach((inp) => inp.addEventListener('change', () => {
        const box = $(inp.dataset.preview); if (!box) return;
        if (!inp.multiple) box.innerHTML = '';
        [...inp.files].forEach((f) => { const img = document.createElement('img'); img.src = URL.createObjectURL(f); box.appendChild(img); });
    }));

    // ---------------- Demo forms (no backend) ----------------
    $$('form[data-demo-form]').forEach((form) => form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!form.checkValidity()) { form.classList.add('was-validated'); return showToast('Please check the required fields.', 'danger'); }
        const pw = form.querySelector('[name=new_password]'), pc = form.querySelector('[name=new_password_confirmation]');
        if (pw && pw.value !== pc.value) return showToast('Passwords do not match.', 'danger');
        const modalEl = form.closest('.modal'); if (modalEl) bootstrap.Modal.getInstance(modalEl)?.hide();
        showToast(form.dataset.message || 'Saved successfully (demo).');
        if (form.dataset.redirect) setTimeout(() => (location.href = form.dataset.redirect), 900);
    }));
})();
