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
    const booked = data.booked || [];
    // vrai si cette table est déjà réservée à cette date et cette heure
    const isBooked = (tableId, date, time) => booked.some((b) => b.table_id === tableId && b.date === date && b.time === time);

    // ---- Slots: deterministic "busy" times per restaurant/date
        // ---- Slots : un créneau est complet quand toutes les tables disponibles sont prises
    function renderSlots() {
        const r = state.restaurant;
        document.querySelectorAll('#slotGrid .slot').forEach((b) => {
            const time = b.dataset.time;
            const free = r ? r.tables.filter((t) => t.available && !isBooked(t.id, state.date, time)) : [];
            const busy = r && state.date && free.length === 0;
            b.disabled = !!busy;
            if (busy && state.time === time) state.time = '';
            b.classList.toggle('active', state.time === time);
        });
    }

    // ---- Tables
    function renderTables() {
        const g = $('tableGrid');
        if (!state.restaurant) { g.innerHTML = '<p class="text-muted mb-0">Select a restaurant first.</p>'; return; }
        const tables = state.restaurant.tables;
        if (state.table && (!tables.find((t) => t.id === state.table.id) || state.table.capacity < state.guests || isBooked(state.table.id, state.date, state.time))) state.table = null;        g.innerHTML = tables.map((t) => {
           
            const taken = isBooked(t.id, state.date, state.time);
            const disabled = !t.available || t.capacity < state.guests || taken;
            return `<button type="button" class="table-opt ${state.table?.id === t.id ? 'active' : ''}" data-id="${t.id}" ${disabled ? 'disabled' : ''}>
                <i class="fa-solid fa-chair"></i><strong>${esc(t.name)}</strong><small>${t.capacity} seats · ${esc(t.zone)}</small>${!t.available ? '<small>Unavailable</small>' : taken ? '<small>Booked</small>' : ''}</button>`;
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
               // on remplit le formulaire caché, puis on l'envoie au serveur
        $('f-restaurant').value = state.restaurant.id;
        $('f-table').value = state.table.id;
        $('f-date').value = state.date;
        $('f-time').value = state.time;
        $('f-guests').value = state.guests;
        $('f-notes').value = $('r-notes').value;
        $('f-meals').innerHTML = Object.entries(state.meals)
            .filter(([id, qty]) => qty > 0)
            .map(([id, qty]) => `<input type="hidden" name="meals[${id}]" value="${qty}">`)
            .join('');
        $('reservation-form').submit();
    });

    // ---- Init
    if (data.selected) { state.restaurant = byId(data.selected); }
    renderMeals(); renderAll();
})();
