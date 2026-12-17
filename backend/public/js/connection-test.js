/* Église Baptiste SHALOM — test caméra / micro / débit avant un événement en ligne. */
(function () {
    'use strict';

    var root = document.getElementById('conn-test');
    if (!root) return;

    var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var MIN_UPLOAD = 1.5;
    var results = { camera: false, microphone: false, upload_mbps: 0, download_mbps: null, latency_ms: null, device: navigator.userAgent.slice(0, 250) };
    var stream = null;

    function mark(id, ok, text) {
        var li = document.getElementById(id);
        li.classList.remove('is-ok', 'is-ko', 'is-run');
        li.classList.add(ok === null ? 'is-run' : (ok ? 'is-ok' : 'is-ko'));
        var icon = ok === null ? 'fas fa-circle-notch fa-spin' : (ok ? 'fas fa-check-circle' : 'fas fa-times-circle');
        li.innerHTML = '<i class="' + icon + '"></i> ' + text;
    }

    function now() { return (window.performance && performance.now) ? performance.now() : Date.now(); }

    function testMedia() {
        mark('ct-camera', null, 'Caméra…');
        mark('ct-mic', null, 'Micro…');
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            mark('ct-camera', false, 'Caméra : navigateur non compatible (utilisez Chrome)');
            mark('ct-mic', false, 'Micro : navigateur non compatible');
            return Promise.resolve();
        }
        return navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: true }).then(function (s) {
            stream = s;
            var video = document.getElementById('ct-video');
            video.srcObject = s;
            document.getElementById('ct-placeholder').hidden = true;
            results.camera = s.getVideoTracks().length > 0;
            results.microphone = s.getAudioTracks().length > 0;
            mark('ct-camera', results.camera, results.camera ? 'Caméra détectée' : 'Aucune caméra');
            mark('ct-mic', results.microphone, results.microphone ? 'Micro détecté : parlez, la barre bouge' : 'Aucun micro');
            meter(s);
        }).catch(function () {
            mark('ct-camera', false, 'Caméra refusée : autorisez l’accès dans le navigateur');
            mark('ct-mic', false, 'Micro refusé');
        });
    }

    function meter(s) {
        try {
            var Ctx = window.AudioContext || window.webkitAudioContext;
            var ctx = new Ctx();
            var analyser = ctx.createAnalyser();
            ctx.createMediaStreamSource(s).connect(analyser);
            analyser.fftSize = 256;
            var data = new Uint8Array(analyser.frequencyBinCount);
            var bar = document.getElementById('ct-meter');
            (function loop() {
                analyser.getByteFrequencyData(data);
                var sum = 0;
                for (var i = 0; i < data.length; i++) sum += data[i];
                bar.style.width = Math.min(100, (sum / data.length) * 1.6) + '%';
                requestAnimationFrame(loop);
            })();
        } catch (e) { /* pas d'indicateur, sans gravité */ }
    }

    function testLatency() {
        mark('ct-latency', null, 'Temps de réponse…');
        var samples = [];
        var once = function () {
            var t0 = now();
            return fetch(root.dataset.ping + '?t=' + Date.now(), { cache: 'no-store' }).then(function () { samples.push(now() - t0); });
        };
        return once().then(once).then(once).then(function () {
            samples.sort(function (a, b) { return a - b; });
            results.latency_ms = Math.round(samples[1]);
            mark('ct-latency', results.latency_ms < 800, 'Temps de réponse : ' + results.latency_ms + ' ms');
        }).catch(function () { mark('ct-latency', false, 'Serveur injoignable'); });
    }

    function testDownload() {
        mark('ct-download', null, 'Débit descendant…');
        var t0 = now();
        return fetch(root.dataset.download + '?t=' + Date.now(), { cache: 'no-store' }).then(function (r) { return r.blob(); }).then(function (b) {
            var secs = (now() - t0) / 1000;
            results.download_mbps = Math.round((b.size * 8 / secs / 1e6) * 10) / 10;
            mark('ct-download', results.download_mbps >= 1, 'Débit descendant : ' + results.download_mbps + ' Mb/s');
        }).catch(function () { mark('ct-download', false, 'Débit descendant : échec'); });
    }

    function testUpload() {
        mark('ct-upload', null, 'Débit montant…');
        var size = 1024 * 1024;
        var payload = new Uint8Array(size);
        for (var i = 0; i < size; i += 4096) payload[i] = Math.random() * 255;
        var total = 0, elapsed = 0;
        var send = function () {
            var t0 = now();
            return fetch(root.dataset.upload, {
                method: 'POST',
                body: new Blob([payload]),
                headers: { 'Content-Type': 'application/octet-stream', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                credentials: 'same-origin'
            }).then(function (r) {
                if (!r.ok) throw new Error('upload');
                elapsed += (now() - t0) / 1000;
                total += size;
            });
        };
        return send().then(send).then(function () {
            results.upload_mbps = Math.round((total * 8 / elapsed / 1e6) * 10) / 10;
            mark('ct-upload', results.upload_mbps >= MIN_UPLOAD, 'Débit montant : ' + results.upload_mbps + ' Mb/s (minimum ' + MIN_UPLOAD + ')');
        }).catch(function () { mark('ct-upload', false, 'Débit montant : échec de l’envoi'); });
    }

    function save() {
        var passed = results.camera && results.microphone && results.upload_mbps >= MIN_UPLOAD;
        var box = document.getElementById('ct-result');
        box.hidden = false;
        box.className = 'alert ' + (passed ? 'alert-success' : 'alert-warning');
        box.innerHTML = passed
            ? '<i class="fas fa-check-circle me-2"></i>Parfait : votre connexion convient pour participer en ligne.'
            : '<i class="fas fa-exclamation-triangle me-2"></i>Connexion insuffisante. Rapprochez-vous du routeur, coupez les autres appareils ou choisissez la participation sur place.';

        if (!root.dataset.save) {
            // Sans réservation, le serveur n'enregistre rien : on garde au moins le signal.
            if (window.ocdTrack) window.ocdTrack('connection_test', { passed: passed ? 1 : 0, upload: results.upload_mbps });
            return;
        }
        fetch(root.dataset.save, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Booking-Key': root.dataset.key || '' },
            credentials: 'same-origin',
            body: JSON.stringify(results)
        }).then(function (r) {
            if (r.ok) box.innerHTML += '<br><small>Résultat enregistré avec votre inscription.</small>';
        }).catch(function () {});
    }

    document.getElementById('ct-start').addEventListener('click', function () {
        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin me-1"></i> Test en cours…';
        testMedia().then(testLatency).then(testDownload).then(testUpload).then(save).then(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-redo me-1"></i> Refaire le test';
        });
    });

    window.addEventListener('beforeunload', function () {
        if (stream) stream.getTracks().forEach(function (t) { t.stop(); });
    });
})();
