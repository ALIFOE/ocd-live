/*
 * Église Baptiste SHALOM — formulaire d’inscription à un événement sur une seule page.
 * Utilise exactement la même API (v1) que l'application mobile.
 */
(function () {
    'use strict';

    var dataEl = document.getElementById('booking-data');
    if (!dataEl) return;

    var cfg = JSON.parse(dataEl.textContent);
    var form = document.getElementById('booking-form');
    var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var MAX_MONTHS = 4;

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    };
    var dayLabel = function (iso) {
        var d = new Date(iso + 'T12:00:00Z');
        var label = d.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'UTC' });
        return label.charAt(0).toUpperCase() + label.slice(1);
    };

    var f = {
        mode: $('#f-mode'), date: $('#f-date'), time: $('#f-time'), offer: $('#f-offer'),
        products: $('#f-products'), name: $('#f-name'), phone: $('#f-phone'), email: $('#f-email'),
        country: $('#f-country'), business: $('#f-business'), activity: $('#f-activity'),
        address: $('#f-address'), accept: $('#f-accept')
    };
    var submitting = false;

    function api(path, options) {
        options = options || {};
        var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf };
        if (options.body) headers['Content-Type'] = 'application/json';
        return fetch(cfg.api + path, {
            method: options.method || 'GET',
            headers: headers,
            credentials: 'same-origin',
            body: options.body ? JSON.stringify(options.body) : undefined
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (body) {
                if (!res.ok) throw { status: res.status, body: body };
                return body;
            });
        });
    }

    function track(type, properties) {
        api('/events', { method: 'POST', body: { type: type, properties: properties || {} } }).catch(function () {});
    }

    function showError(message) {
        var box = $('#form-error');
        if (!message) { box.hidden = true; return; }
        box.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>' + esc(message);
        box.hidden = false;
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ------------------------------------------------------------ dates libres */

    function loadDates() {
        var days = [];
        var fetchMonth = function (month, count) {
            return api('/availability/month' + (month ? '?month=' + month : '')).then(function (res) {
                res.days.forEach(function (d) { if (d.status === 'available') days.push(d); });
                if (res.next && count < MAX_MONTHS && days.length < 40) return fetchMonth(res.next, count + 1);
            });
        };
        fetchMonth(null, 1).then(function () {
            if (!days.length) {
                f.date.innerHTML = '<option value="">Aucune date libre pour le moment</option>';
                return;
            }
            f.date.innerHTML = '<option value="">Date *</option>' + days.map(function (d) {
                return '<option value="' + d.date + '">' + esc(dayLabel(d.date)) + ' · ' + d.available + ' libre' + (d.available > 1 ? 's' : '') + '</option>';
            }).join('');
        }).catch(function () {
            f.date.innerHTML = '<option value="">Dates indisponibles : rechargez la page</option>';
        });
    }

    function loadTimes(date) {
        f.time.disabled = true;
        f.time.innerHTML = '<option value="">Chargement…</option>';
        renderSummary();
        if (!date) { f.time.innerHTML = '<option value="">Heure *</option>'; return; }
        api('/availability/day?date=' + date).then(function (res) {
            var free = res.slots.filter(function (s) { return s.available; });
            f.time.innerHTML = '<option value="">' + (free.length ? 'Heure *' : 'Plus de place ce jour-là') + '</option>' + res.slots.map(function (s) {
                return '<option value="' + s.starts_at + '"' + (s.available ? '' : ' disabled') + ' data-label="' + s.local_start + ' – ' + s.local_end + '">'
                    + s.local_start + ' – ' + s.local_end + (s.available ? '' : ' (pris)') + '</option>';
            }).join('');
            f.time.disabled = !free.length;
            if (free.length === 1) f.time.value = free[0].starts_at;
            renderSummary();
        }).catch(function () {
            f.time.innerHTML = '<option value="">Heures indisponibles : réessayez</option>';
        });
        track('day_viewed', { date: date });
    }

    /* ------------------------------------------------------------ formules */

    function currentOffer() {
        var value = f.offer.value || '';
        var parts = value.split(':');
        if (parts[0] === 'credit') {
            var credit = cfg.credits.filter(function (c) { return String(c.id) === parts[1]; })[0];
            return credit ? { type: 'credit', id: credit.id, name: credit.package + ' (prépayé)', total: 'Déjà payé' } : null;
        }
        if (parts[0] === 'package') {
            var slug = parts.slice(1).join(':');
            var pkg = cfg.packages.filter(function (p) { return p.slug === slug; })[0];
            return pkg ? { type: 'package', slug: pkg.slug, name: pkg.name, total: pkg.price_label } : null;
        }
        return null;
    }

    function renderOffers() {
        var mode = f.mode.value;
        var previous = f.offer.value || (cfg.preset.credit ? 'credit:' + cfg.preset.credit : (cfg.preset.package ? 'package:' + cfg.preset.package : ''));
        var fits = function (modes) { return !mode || modes.indexOf(mode) !== -1; };
        var credits = cfg.credits.filter(function (c) { return fits(c.modes); });
        var packages = cfg.packages.filter(function (p) { return fits(p.modes); });

        var html = '<option value="" disabled>Formule *</option>';
        if (credits.length) {
            html += '<optgroup label="Mes crédits d’inscription">' + credits.map(function (c) {
                return '<option value="credit:' + c.id + '">' + esc(c.package) + ' — ' + c.remaining + ' restant' + (c.remaining > 1 ? 's' : '') + '</option>';
            }).join('') + '</optgroup><optgroup label="Nouvelle formule">';
        }
        html += packages.map(function (p) {
            return '<option value="package:' + esc(p.slug) + '">' + esc(p.name) + ' — ' + esc(p.price_label) + '</option>';
        }).join('');
        if (credits.length) html += '</optgroup>';
        f.offer.innerHTML = html;

        var values = $$('option', f.offer).map(function (o) { return o.value; });
        f.offer.value = previous && values.indexOf(previous) !== -1 ? previous : (values[1] || '');
        renderSummary();
    }

    /* ------------------------------------------------------------ récapitulatif */

    function renderSummary() {
        var timeOption = f.time.options[f.time.selectedIndex];
        var dateOption = f.date.options[f.date.selectedIndex];
        var offer = currentOffer();
        $('#sum-mode').textContent = f.mode.value === 'presentiel' ? 'Sur place' : (f.mode.value === 'distance' ? 'En ligne' : '—');
        $('#sum-date').textContent = f.date.value && dateOption ? dayLabel(f.date.value) : '—';
        $('#sum-time').textContent = f.time.value && timeOption ? timeOption.getAttribute('data-label') + ' (Lomé)' : '—';
        $('#sum-package').textContent = offer ? offer.name : '—';
        $('#sum-total').textContent = offer ? offer.total : '—';
        $('#hold-note').hidden = !!(offer && offer.type === 'credit');
    }

    /* ------------------------------------------------------------ interactions */

    f.mode.addEventListener('change', function () {
        renderOffers();
        track('mode_selected', { mode: f.mode.value, from: 'form' });
    });
    f.date.addEventListener('change', function () { loadTimes(f.date.value); });
    f.time.addEventListener('change', function () {
        renderSummary();
        if (f.time.value) track('slot_selected', { starts_at: f.time.value });
    });
    f.offer.addEventListener('change', function () {
        renderSummary();
        track('package_selected', { offer: f.offer.value });
    });
    form.addEventListener('input', function (e) {
        if (e.target.classList.contains('is-invalid') && e.target.checkValidity()) {
            e.target.classList.remove('is-invalid');
            var next = e.target.nextElementSibling;
            if (next && next.classList.contains('ocd-field-error')) next.remove();
        }
    });
    form.addEventListener('change', function (e) {
        if (e.target.classList.contains('is-invalid') && e.target.checkValidity()) e.target.classList.remove('is-invalid');
    });
    // Le bandeau d'erreur disparaît dès que tous les champs signalés sont corrigés.
    ['input', 'change'].forEach(function (type) {
        form.addEventListener(type, function () {
            if (!$('.is-invalid', form)) showError(null);
        });
    });

    if (cfg.user) {
        f.name.value = f.name.value || cfg.user.name || '';
        f.email.value = cfg.user.email || '';
        f.email.readOnly = true;
        f.phone.value = f.phone.value || cfg.user.phone || '';
    }

    /* ------------------------------------------------------------ envoi */

    function clearErrors() {
        $$('.is-invalid', form).forEach(function (el) { el.classList.remove('is-invalid'); });
        $$('.ocd-field-error', form).forEach(function (el) { el.remove(); });
    }

    function fieldFor(key) {
        if (key === 'business.public_phone' || key === 'business.whatsapp') key = 'contact.phone';
        if (key === 'credit_id') key = 'package';
        if (key === 'consent_recording') key = 'accept_terms';
        return $('[data-field="' + key + '"]', form);
    }

    function showFieldErrors(errors) {
        var first = null;
        Object.keys(errors).forEach(function (key) {
            var el = fieldFor(key);
            if (!el || el.classList.contains('is-invalid')) return;
            el.classList.add('is-invalid');
            var msg = document.createElement('div');
            msg.className = 'ocd-field-error';
            msg.textContent = errors[key][0];
            (el.closest('.custom-checkbox') || el).insertAdjacentElement('afterend', msg);
            first = first || el;
        });
        if (first && first.type !== 'checkbox') first.focus();
    }

    var submitLabel = $('#btn-submit').innerHTML;

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (submitting) return;
        clearErrors();

        var invalid = $$('input, select, textarea', form).filter(function (el) { return !el.disabled && !el.checkValidity(); });
        if (f.time.disabled && !f.time.value) invalid.unshift(f.date.value ? f.time : f.date);
        if (invalid.length) {
            invalid.forEach(function (el) { el.classList.add('is-invalid'); });
            showError(invalid.indexOf(f.accept) !== -1 && invalid.length === 1
                ? 'Cochez la case pour accepter les conditions.'
                : 'Complétez les champs marqués en rouge.');
            if (invalid[0].type !== 'checkbox') invalid[0].focus();
            return;
        }
        showError(null);

        var offer = currentOffer();
        var phone = f.phone.value.trim();
        var payload = {
            mode: f.mode.value,
            starts_at: f.time.value,
            package: offer && offer.type === 'package' ? offer.slug : null,
            credit_id: offer && offer.type === 'credit' ? offer.id : null,
            country: f.country.value,
            products: f.products.value.trim(),
            notes: null,
            contact: { name: f.name.value.trim(), email: f.email.value.trim(), phone: phone },
            business: {
                name: f.business.value.trim(),
                activity: f.activity.value.trim(),
                address: f.address.value.trim(),
                city: null,
                public_phone: phone,
                whatsapp: phone,
                socials: null
            },
            consent_recording: f.accept.checked,
            accept_terms: f.accept.checked
        };

        submitting = true;
        var btn = $('#btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin me-1"></i> Inscription en cours…';

        api('/bookings', { method: 'POST', body: payload }).then(function (res) {
            btn.innerHTML = '<i class="fas fa-check me-1"></i> Place bloquée !';
            window.location.href = res.data.links.tracking;
        }).catch(function (err) {
            submitting = false;
            btn.disabled = false;
            btn.innerHTML = submitLabel;
            var body = (err && err.body) || {};

            if (err.status === 409) {
                loadTimes(f.date.value);
                f.time.classList.add('is-invalid');
                showError(body.message || 'Cette date vient d’être prise. Choisissez une autre heure.');
            } else if (err.status === 422 && body.errors) {
                showFieldErrors(body.errors);
                showError(body.message || 'Certaines informations sont à corriger.');
            } else if (err.status === 419) {
                showError('Votre session a expiré : la page va se recharger.');
                setTimeout(function () { window.location.reload(); }, 2000);
            } else if (err.status === 429) {
                showError('Trop de tentatives. Patientez une minute puis réessayez.');
            } else {
                showError('Connexion impossible. Vérifiez votre réseau puis réessayez.');
            }
        });
    });

    /* ------------------------------------------------------------ démarrage */

    if (cfg.preset.credit && !f.mode.value) {
        var credit = cfg.credits.filter(function (c) { return c.id === cfg.preset.credit; })[0];
        if (credit && credit.modes.length === 1) f.mode.value = credit.modes[0];
    }
    renderOffers();
    loadDates();
})();
