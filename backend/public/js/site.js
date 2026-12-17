/*
 * Église Baptiste SHALOM — comportements propres au site (le thème Audicast reste piloté par assets/js/main.js) :
 * question WhatsApp, mesure des clics, application installable (PWA).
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

    /* ------------------------------------------------ Question envoyée directement sur WhatsApp */
    $(document).on('submit', '.ocd-wa-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var text = $.trim($form.find('input[name="question"]').val()) || 'Bonjour Église Baptiste SHALOM, j’ai une question.';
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
