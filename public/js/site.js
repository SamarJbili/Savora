/* Savora — public site scripts */
(function () {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];

    // Toast helper (also used by reservation.js)
    window.showToast = function (message, type = 'success') {
        const area = $('#toastArea');
        const el = document.createElement('div');
        el.className = `toast align-items-center text-bg-${type} border-0`;
        el.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
        area.appendChild(el);
        const t = new bootstrap.Toast(el, { delay: 3500 });
        t.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    };

    // Navbar: solid after scroll
    const nav = $('#siteNavbar');
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Reveal on scroll
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => entries.forEach((e) => {
            if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
        }), { threshold: 0.12 });
        $$('.reveal').forEach((el) => io.observe(el));
    } else { $$('.reveal').forEach((el) => el.classList.add('visible')); }

    // Date inputs: min = today
    const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    $$('input[type=date][data-min-today]').forEach((i) => { i.min = today; if (!i.value && i.id === 's-date') i.value = today; });

    // Password toggle
    $$('.toggle-password').forEach((b) => b.addEventListener('click', () => {
        const input = b.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        b.innerHTML = `<i class="fa-regular fa-eye${show ? '-slash' : ''}"></i>`;
    }));

    // Demo auth forms: validate then redirect (no backend yet)
    $$('form[data-demo-redirect]').forEach((form) => form.addEventListener('submit', (e) => {
        e.preventDefault();
        const pw = form.querySelector('#password'), pc = form.querySelector('#password_confirmation');
        if (!form.checkValidity()) { form.classList.add('was-validated'); return showToast('Please fill in all required fields.', 'danger'); }
        if (pc && pw.value !== pc.value) return showToast('Passwords do not match.', 'danger');
        showToast('Success! Redirecting…');
        setTimeout(() => (location.href = form.dataset.demoRedirect), 800);
    }));

    // Restaurants page: client-side filters
    const grid = $('#restaurantGrid');
    if (grid) {
        const items = $$('.restaurant-item', grid);
        const f = { q: $('#f-search'), city: $('#f-city'), cuisine: $('#f-cuisine'), rating: $('#f-rating'), sort: $('#f-sort') };
        const apply = () => {
            const q = f.q.value.trim().toLowerCase();
            let n = 0;
            items.forEach((el) => {
                const ok = (!q || el.dataset.name.includes(q)) && (!f.city.value || el.dataset.city === f.city.value) &&
                    (!f.cuisine.value || el.dataset.cuisine === f.cuisine.value) && +el.dataset.rating >= +f.rating.value;
                el.classList.toggle('d-none', !ok);
                if (ok) n++;
            });
            const sorted = [...items].sort((a, b) => f.sort.value === 'name' ? a.dataset.title.localeCompare(b.dataset.title) : b.dataset.rating - a.dataset.rating);
            sorted.forEach((el) => grid.appendChild(el));
            $('#resultCount').textContent = n;
            $('#noResults').classList.toggle('d-none', n > 0);
        };
        Object.values(f).forEach((el) => el.addEventListener('input', apply));
        apply();
    }

    // Restaurant details: menu category tabs
    const tabs = $('#menuTabs');
    if (tabs) tabs.addEventListener('click', (e) => {
        const btn = e.target.closest('button'); if (!btn) return;
        $$('button', tabs).forEach((b) => b.classList.toggle('active', b === btn));
        $$('.menu-section').forEach((s) => s.classList.toggle('d-none', btn.dataset.category !== 'all' && s.dataset.category !== btn.dataset.category));
    });

    // My reservations: cancel flow
    const modalEl = $('#cancelModal');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        let current = null;
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-cancel]'); if (!btn) return;
            current = btn.closest('.booking-card');
            $('#cancelName').textContent = btn.dataset.name;
            modal.show();
        });
        $('#cancelConfirm').addEventListener('click', () => {
            if (!current) return;
            const st = $('[data-status]', current);
            st.className = 'status status-cancelled'; st.textContent = 'cancelled';
            $('[data-cancel]', current)?.remove();
            modal.hide();
            showToast('Reservation cancelled.', 'secondary');
        });
    }
})();
