/* Église Baptiste SHALOM — page de suivi : compte à rebours du blocage, copie du numéro, mise à jour automatique du statut. */
(function () {
    'use strict';

    var root = document.querySelector('.ocd-booking-status');
    if (!root) return;

    // Copier un numéro Mobile Money
    Array.prototype.forEach.call(document.querySelectorAll('[data-copy]'), function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-copy');
            var html = btn.innerHTML;
            var done = function () {
                btn.innerHTML = '<i class="fas fa-check me-1"></i> Copié';
                setTimeout(function () { btn.innerHTML = html; }, 1800);
            };
            if (navigator.clipboard) navigator.clipboard.writeText(value).then(done, done); else done();
        });
    });

    // Compte à rebours du blocage de place (compteurs du thème)
    var seconds = parseInt(root.getAttribute('data-hold-seconds') || '0', 10);
    var min = document.getElementById('hold-min');
    var sec = document.getElementById('hold-sec');
    if (min && sec && seconds > 0) {
        var tick = function () {
            if (seconds <= 0) { window.location.reload(); return; }
            min.textContent = Math.floor(seconds / 60);
            sec.textContent = ('0' + (seconds % 60)).slice(-2);
            if (seconds <= 120) document.getElementById('hold-countdown').classList.add('is-urgent');
            seconds--;
        };
        tick();
        setInterval(tick, 1000);
    }

    // Mise à jour automatique tant qu'une action de l'équipe est attendue
    var watched = ['payment_submitted', 'to_validate'];
    if (watched.indexOf(root.getAttribute('data-status')) === -1) return;

    setInterval(function () {
        if (document.hidden) return;
        fetch(root.getAttribute('data-api'), {
            headers: { 'Accept': 'application/json', 'X-Booking-Key': root.getAttribute('data-key') || '' },
            credentials: 'same-origin'
        }).then(function (r) { return r.ok ? r.json() : null; }).then(function (res) {
            if (res && res.data && res.data.status.value !== root.getAttribute('data-status')) window.location.reload();
        }).catch(function () {});
    }, 20000);
})();
