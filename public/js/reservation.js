/* Savora — reservation page logic (frontend only, dummy data) */
(function () {
    'use strict';
    const root = document.getElementById('reservation-app');
    if (!root) return;
    const $ = (s) => document.getElementById(s);
    const data = JSON.parse($('reservation-data').textContent);
    const money = (n) => n.toFixed(2) + ' ' + window.APP.currency;
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fallback = document.querySelector('link[href*="site.css"]').href.replace('css/site.css', 'images/placeholder.svg');

    const state = { restaurant: null, date: $('r-date').value, time: $('slotGrid').dataset.prefill || '', guests: +$('guestStepper').dataset.value || 2, table: null, meals: {} };
    const byId = (id) => data.restaurants.find((r) => r.id === +id) || null;

    // ---- Slots: deterministic "busy" times per restaurant/date
    function renderSlots() {
        const r = state.restaurant;
        const seed = r ? r.id * 3 + (state.date ? +state.date.slice(-2) : 0) : 0;
        document.querySelectorAll('#slotGrid .slot').forEach((b, i) => {
            const busy = r && (i * 7 + seed) % 6 === 0;
            b.disabled = !!busy;
            if (busy && state.time === b.dataset.time) state.time = '';
            b.classList.toggle('active', state.time === b.dataset.time);
        });
    }

    // ---- Tables
    function renderTables() {
        const g = $('tableGrid');
        if (!state.restaurant) { g.innerHTML = '<p class="text-muted mb-0">Select a restaurant first.</p>'; return; }
        const tables = state.restaurant.tables;
        if (state.table && (!tables.find((t) => t.id === state.table.id) || state.table.capacity < state.guests)) state.table = null;
        g.innerHTML = tables.map((t) => {
            const disabled = !t.available || t.capacity < state.guests;
            return `<button type="button" class="table-opt ${state.table?.id === t.id ? 'active' : ''}" data-id="${t.id}" ${disabled ? 'disabled' : ''}>
                <i class="fa-solid fa-chair"></i><strong>${esc(t.name)}</strong><small>${t.capacity} seats · ${esc(t.zone)}</small>${!t.available ? '<small>Unavailable</small>' : ''}</button>`;
        }).join('');
    }

    // ---- Meals
    function renderMeals() {
        const box = $('mealList');
        if (!state.restaurant) { box.innerHTML = '<p class="text-muted mb-0">Select a restaurant to see its menu.</p>'; return; }
        const cats = [...new Set(state.restaurant.meals.map((m) => m.category))];
        box.innerHTML = cats.map((c) => `<div class="cat-label">${esc(c)}</div>` + state.restaurant.meals.filter((m) => m.category === c).map((m) => `
            <div class="meal-row">
                <img src="${esc(m.image)}" alt="" onerror="this.onerror=null;this.src='${fallback}'">
                <div class="flex-fill"><strong>${esc(m.name)}</strong><div class="small text-muted">${esc(m.description)}</div><span class="meal-price small">${money(m.price)}</span></div>
                <div class="stepper" data-meal="${m.id}"><button type="button" data-d="-1"><i class="fa-solid fa-minus"></i></button><output>${state.meals[m.id] || 0}</output><button type="button" data-d="1"><i class="fa-solid fa-plus"></i></button></div>
            </div>`).join('')).join('');
    }

    // ---- Summary
    function renderSummary() {
        const r = state.restaurant;
        $('sum-restaurant').textContent = r ? r.name : '—';
        $('sum-date').textContent = state.date ? new Date(state.date + 'T00:00').toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) : '—';
        $('sum-time').textContent = state.time || '—';
        $('sum-guests').textContent = state.guests;
        $('sum-table').textContent = state.table ? `${state.table.name} (${state.table.capacity} seats)` : '—';
        const chosen = r ? r.meals.filter((m) => state.meals[m.id] > 0) : [];
        const total = chosen.reduce((s, m) => s + m.price * state.meals[m.id], 0);
        $('sum-meals').innerHTML = chosen.length ? chosen.map((m) => `<div class="d-flex justify-content-between"><span>${state.meals[m.id]}× ${esc(m.name)}</span><span>${money(m.price * state.meals[m.id])}</span></div>`).join('') : '<em class="text-white-50">No meals selected</em>';
        $('sum-total').textContent = money(total);
        $('guestCount').textContent = state.guests;
    }
    const renderAll = () => { renderSlots(); renderTables(); renderSummary(); };

    // ---- Events
    $('r-restaurant').addEventListener('change', (e) => { state.restaurant = byId(e.target.value); state.table = null; state.meals = {}; renderMeals(); renderAll(); });
    $('r-date').addEventListener('change', (e) => { state.date = e.target.value; renderAll(); });
    $('slotGrid').addEventListener('click', (e) => { const b = e.target.closest('.slot'); if (!b || b.disabled) return; state.time = b.dataset.time; renderAll(); });
    $('guestStepper').addEventListener('click', (e) => { const b = e.target.closest('button'); if (!b) return; state.guests = Math.min(10, Math.max(1, state.guests + +b.dataset.step)); renderAll(); });
    $('tableGrid').addEventListener('click', (e) => { const b = e.target.closest('.table-opt'); if (!b || b.disabled) return; state.table = state.restaurant.tables.find((t) => t.id === +b.dataset.id); renderAll(); });
    $('mealList').addEventListener('click', (e) => {
        const b = e.target.closest('button[data-d]'); if (!b) return;
        const id = b.closest('[data-meal]').dataset.meal;
        state.meals[id] = Math.max(0, (state.meals[id] || 0) + +b.dataset.d);
        b.parentElement.querySelector('output').textContent = state.meals[id];
        renderSummary();
    });
    $('confirmBtn').addEventListener('click', () => {
        const err = $('formError');
        const missing = !state.restaurant ? 'Please choose a restaurant.' : !state.date ? 'Please select a date.' : !state.time ? 'Please select a time.' : !state.table ? 'Please choose a table.' : '';
        err.classList.toggle('d-none', !missing); err.textContent = missing;
        if (missing) return;
        $('refCode').textContent = 'RSV-' + String(Math.floor(10000 + Math.random() * 89999));
        new bootstrap.Modal($('successModal')).show();
    });

    // ---- Init
    if (data.selected) { state.restaurant = byId(data.selected); }
    renderMeals(); renderAll();
})();
