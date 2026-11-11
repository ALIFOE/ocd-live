/*
 * OCD Live — comportements propres au site (le thème Audicast reste piloté par assets/js/main.js) :
 * intro animée du logo, choix « à distance / en présentiel », question WhatsApp, mesure des clics.
 */
(function ($) {
    'use strict';

    var csrf = $('meta[name="csrf-token"]').attr('content');
    var api = document.body.getAttribute('data-api') || '/api/v1';

    function track(type, properties) {
        try {
            fetch(api + '/events', {
                method: 'POST',
                keepalive: true,
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ type: type, properties: $.extend({ page: location.pathname }, properties || {}) })
            }).catch(function () {});
        } catch (e) { /* jamais bloquant */ }
    }
    window.ocdTrack = track;

    /* ------------------------------------------------ Les deux choix */
    var $choice = $('#ocd-choice');

    function openChoice() {
        if (!$choice.length) return;
        $choice.addClass('show').attr('aria-hidden', 'false');
        $('html').addClass('ocd-lock');
        setTimeout(function () { $choice.find('.ocd-choice-card .vs-btn').first().trigger('focus'); }, 700);
    }

    function closeChoice() {
        $choice.removeClass('show').attr('aria-hidden', 'true');
        $('html').removeClass('ocd-lock');
    }

    $(document).on('click', '[data-ocd-choice]', function (e) {
        e.preventDefault();
        $('.sidemenu-wrapper').removeClass('show');
        $('.vs-menu-wrapper').removeClass('vs-body-visible');
        openChoice();
    });
    $choice.on('click', '[data-ocd-close]', function (e) {
        e.preventDefault();
        closeChoice();
    });
    $choice.on('click', function (e) {
        if (!$(e.target).closest('.ocd-choice-card, .title-area, [data-ocd-close]').length) closeChoice();
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $choice.hasClass('show')) closeChoice();
    });
    $choice.on('click', 'a[data-mode]', function () {
        track('mode_selected', { mode: $(this).data('mode'), from: 'popup' });
    });

    /* ------------------------------------------------ Après l'intro du logo (jouée par partials/intro) : les deux choix */
    var intro = document.getElementById('ocd-intro');
    if (intro) {
        if (document.documentElement.classList.contains('ocd-no-intro')) {
            intro.parentNode.removeChild(intro);
        } else if (intro.getAttribute('data-choice') === '1') {
            var afterIntro = function () { setTimeout(openChoice, 200); };
            if (window.ocdIntroDone) afterIntro();
            else document.addEventListener('ocd:intro-done', afterIntro);
        }
    }

    /* ------------------------------------------------ Question envoyée directement sur WhatsApp */
    $(document).on('submit', '.ocd-wa-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var text = $.trim($form.find('input[name="question"]').val()) || 'Bonjour OCD Live, j’ai une question sur les lives.';
        track('cta_whatsapp', { from: 'question' });
        window.open('https://wa.me/' + $form.data('number') + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
    });

    /* ------------------------------------------------ Signaux « Appeler / WhatsApp » */
    $(document).on('click', '[data-event]', function () {
        track($(this).data('event'));
    });

    /* Application installable (PWA) */
    if ('serviceWorker' in navigator && location.protocol === 'https:') {
        navigator.serviceWorker.register(document.body.getAttribute('data-sw') || '/sw.js').catch(function () {});
    }
})(jQuery);
