{{-- Intro de l'accueil : le logo officiel se dessine (ruban de l'infini « OC » puis le « D »), « Live » monte,
     puis l'écran s'ouvre sur le site et les deux propositions. Mêmes tracés que images/brand/logo-ocd-live.svg. --}}
<script>
    try {
        if (sessionStorage.getItem('ocd_intro') && !/[?&]intro=1/.test(location.search)) {
            document.documentElement.classList.add('ocd-no-intro');
        }
    } catch (e) {}
</script>
<div class="ocd-intro" id="ocd-intro" data-choice="1" aria-hidden="true">
    <div class="ocd-intro-panel is-top"></div>
    <div class="ocd-intro-panel is-bottom"></div>
    <div class="ocd-intro-content">
        <svg class="ocd-intro-logo" viewBox="110 34 644 366" width="644" height="366" focusable="false">
            <defs>
                <mask id="ocdi-m1" maskUnits="userSpaceOnUse" x="100" y="20" width="680" height="300">
                    <path class="ocdi-pen" data-pen="ribbon" data-len="130" pathLength="100" stroke-width="88" d="M600,239 L500,239 C478,239 462,249.95 442.97,249.95 L434.97,249.95"/>
                    <path class="ocdi-pen" data-pen="ribbon" data-len="103" pathLength="100" stroke-width="60" d="M442.97,249.95 A93.05 93.05 0 0 1 359.63,198.28 L356.07,191.11"/>
                    <path class="ocdi-pen" data-pen="ribbon" data-len="92" pathLength="100" stroke-width="58" d="M359.63,198.28 L318.62,115.69 L315.06,108.52"/>
                    <path class="ocdi-pen" data-pen="ribbon" data-len="555" pathLength="100" stroke-width="72" d="M318.62,115.69 A94.7 94.7 0 1 0 318.98,199.18 L342.8,150.15"/>
                    <path class="ocdi-pen" data-pen="patch" data-from="834" data-len="83" pathLength="100" stroke-width="40" d="M308.85,197.71 A85 85 0 0 0 308.85,117.89"/>
                </mask>
                <mask id="ocdi-m3" maskUnits="userSpaceOnUse" x="100" y="20" width="680" height="300">
                    <path class="ocdi-pen" data-pen="ribbon" data-len="252" pathLength="100" stroke-width="72" d="M339.3,157.35 L359.27,116.24 A93.05 93.05 0 0 1 442.97,63.85 L545,63.85"/>
                </mask>
                <mask id="ocdi-m2" maskUnits="userSpaceOnUse" x="100" y="20" width="680" height="300">
                    <path class="ocdi-pen" data-pen="bowl" pathLength="100" stroke-width="72" d="M500,63.08 L629.4,63.08 A93.7 93.7 0 0 1 723.1,156.78 A93.7 93.7 0 0 1 629.4,250.48 L505,250.48"/>
                    <path class="ocdi-pen" data-pen="stem" pathLength="100" stroke-width="100" d="M522,30 L506,190"/>
                </mask>
                <clipPath id="ocdi-c1"><path clip-rule="evenodd" d="M 343.42,104.48 A 121.9 121.9 0 1 0 339.96,217.71 A 120 120 0 0 0 444,277.9 L 497.6,277.9 L 575.1,200.4 L 493.5,200.4 L 485,206.8 C 470.5,217.4 457.5,222 441.94,222 A 66.1 66.1 0 0 1 382.5,184.82 Z M 166.3,157.8 A 67.5 67.5 0 1 0 301.3,157.8 A 67.5 67.5 0 1 0 166.3,157.8 Z M 294.03,127.32 L 343.42,104.48 L 382.5,184.82 L 336.93,212.09 Z"/></clipPath>
                <clipPath id="ocdi-c3"><path d="M 344.53,90.77 A 120 120 0 0 1 444,37.9 L 521.84,37.9 L 469.94,89.8 L 441.94,89.8 A 66.1 66.1 0 0 0 375.84,155.13 Z"/></clipPath>
                <clipPath id="ocdi-cm"><path clip-rule="evenodd" d="M 343.42,104.48 A 121.9 121.9 0 1 0 339.96,217.71 A 120 120 0 0 0 444,277.9 L 497.6,277.9 L 575.1,200.4 L 493.5,200.4 L 485,206.8 C 470.5,217.4 457.5,222 441.94,222 A 66.1 66.1 0 0 1 382.5,184.82 Z M 166.3,157.8 A 67.5 67.5 0 1 0 301.3,157.8 A 67.5 67.5 0 1 0 166.3,157.8 Z"/><path d="M 344.53,90.77 A 120 120 0 0 1 444,37.9 L 521.84,37.9 L 469.94,89.8 L 441.94,89.8 A 66.1 66.1 0 0 0 375.84,155.13 Z"/><path d="M 542.58,36.9 L 630.6,36.9 A 120.4 120.4 0 0 1 751,157.3 A 120.4 120.4 0 0 1 630.6,277.7 L 517.98,277.7 L 572.43,223.25 L 628.2,223.25 A 67 67 0 0 0 695.2,156.25 A 67 67 0 0 0 628.2,89.25 L 559.07,89.25 L 559.07,113.03 L 492.38,179.72 L 492.38,87.1 Z"/></clipPath>
                <clipPath id="ocdi-cw"><rect x="440" y="262" width="320" height="136.6"/></clipPath>
                <filter id="ocdi-b" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="6.5"/></filter>
                <linearGradient id="ocdi-g"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".6"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
            </defs>
            <g fill="#F26A04">
                <g mask="url(#ocdi-m1)" data-mask>
                    <path fill-rule="evenodd" d="M 343.42,104.48 A 121.9 121.9 0 1 0 339.96,217.71 A 120 120 0 0 0 444,277.9 L 497.6,277.9 L 575.1,200.4 L 493.5,200.4 L 485,206.8 C 470.5,217.4 457.5,222 441.94,222 A 66.1 66.1 0 0 1 382.5,184.82 Z M 166.3,157.8 A 67.5 67.5 0 1 0 301.3,157.8 A 67.5 67.5 0 1 0 166.3,157.8 Z"/>
                </g>
                <g mask="url(#ocdi-m3)" data-mask>
                    <path d="M 344.53,90.77 A 120 120 0 0 1 444,37.9 L 521.84,37.9 L 469.94,89.8 L 441.94,89.8 A 66.1 66.1 0 0 0 375.84,155.13 Z"/>
                </g>
                <g mask="url(#ocdi-m2)" data-mask>
                    <path d="M 542.58,36.9 L 630.6,36.9 A 120.4 120.4 0 0 1 751,157.3 A 120.4 120.4 0 0 1 630.6,277.7 L 517.98,277.7 L 572.43,223.25 L 628.2,223.25 A 67 67 0 0 0 695.2,156.25 A 67 67 0 0 0 628.2,89.25 L 559.07,89.25 L 559.07,113.03 L 492.38,179.72 L 492.38,87.1 Z"/>
                </g>
            </g>
            <g class="ocdi-shade" fill="#000">
                <path opacity=".3" filter="url(#ocdi-b)" clip-path="url(#ocdi-c1)" d="M 316.54,158.52 L 336.28,197.51 L 329.14,201.13 L 309.4,162.13 Z"/>
                <path opacity=".3" filter="url(#ocdi-b)" clip-path="url(#ocdi-c3)" d="M 344.28,119.95 L 365.38,163.34 L 372.57,159.84 L 351.47,116.45 Z"/>
            </g>
            <g clip-path="url(#ocdi-cm)">
                <g class="ocdi-shine"><rect x="0" y="20" width="120" height="300" transform="skewX(-22)" fill="url(#ocdi-g)"/></g>
            </g>
            <g fill="#fff" clip-path="url(#ocdi-cw)">
                <path class="ocdi-letter" d="M460,293 H485.5 V379 H519.3 V398.2 H460 Z"/>
                <path class="ocdi-letter" d="M526.9,313.8 H553 V398.2 H526.9 Z"/>
                <path class="ocdi-letter" d="M559.8,313.8 H586.6 L604.9,374.3 L622.8,313.8 H650.2 L620.2,398.2 H589.8 Z"/>
                <path class="ocdi-letter" fill-rule="evenodd" d="M 733.35,370.5 A 42 42.6 0 1 1 735.48,362.3 L 676.35,362.3 A 18.5 22.4 0 0 0 707.81,370.5 Z M 676.6,348 A 18.5 22.4 0 0 1 711.4,348 Z"/>
            </g>
            <circle class="ocdi-pulse" cx="540" cy="291.7" r="14.2" fill="none" stroke="#F26A04" stroke-width="3" vector-effect="non-scaling-stroke"/>
            <circle class="ocdi-dot" cx="540" cy="291.7" r="14.2" fill="#fff"/>
        </svg>
        <p class="ocd-intro-tagline">Télé-achat en direct</p>
    </div>
    <button type="button" class="vs-btn style2 ocd-intro-skip">Passer</button>
</div>
<script>
    (function () {
        var root = document.documentElement, intro = document.getElementById('ocd-intro');
        if (!intro || root.classList.contains('ocd-no-intro')) return;

        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var OPEN_AT = 3000, RIBBON = [120, 1150], BOWL = [1000, 750], STEM = [1000, 480];
        var pens = intro.querySelectorAll('.ocdi-pen'), ribbon = [], total = 0, opened = false, i;
        var bowl = intro.querySelector('[data-pen="bowl"]'), stem = intro.querySelector('[data-pen="stem"]');

        // Le ruban « OC » est une seule ligne découpée en tronçons (chacun prend le relais du précédent) ;
        // un tronçon « patch » se dessine en parallèle, à partir de la position data-from du ruban.
        for (i = 0; i < pens.length; i++) {
            var kind = pens[i].getAttribute('data-pen'), length = +pens[i].getAttribute('data-len');
            if (kind === 'ribbon') {
                ribbon.push({ el: pens[i], from: total, len: length });
                total += length;
            } else if (kind === 'patch') {
                ribbon.push({ el: pens[i], from: +pens[i].getAttribute('data-from'), len: length });
            }
        }

        function clamp(v) { return v < 0 ? 0 : (v > 1 ? 1 : v); }
        function easeInOut(t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
        function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
        function draw(el, k) { el.style.strokeDashoffset = 100 - 100 * k; }

        function finish() {
            for (i = 0; i < pens.length; i++) draw(pens[i], 1);
            var masked = intro.querySelectorAll('[data-mask]');
            for (i = 0; i < masked.length; i++) masked[i].removeAttribute('mask');
        }

        function open() {
            if (opened) return;
            opened = true;
            try { sessionStorage.setItem('ocd_intro', '1'); } catch (e) {}
            intro.classList.add('is-open');
            setTimeout(function () {
                intro.classList.add('is-done');
                root.classList.remove('ocd-lock');
                window.ocdIntroDone = true;
                document.dispatchEvent(new Event('ocd:intro-done'));
            }, reduce ? 50 : 1000);
        }

        root.classList.add('ocd-lock');
        intro.querySelector('.ocd-intro-skip').addEventListener('click', open);

        if (reduce || !window.requestAnimationFrame) {
            finish();
            intro.classList.add('is-static');
            setTimeout(open, 1200);
            return;
        }

        var start = null;
        function frame(now) {
            if (start === null) start = now;
            var t = now - start, s = easeInOut(clamp((t - RIBBON[0]) / RIBBON[1])) * total;
            for (i = 0; i < ribbon.length; i++) draw(ribbon[i].el, clamp((s - ribbon[i].from) / ribbon[i].len));
            draw(bowl, easeOut(clamp((t - BOWL[0]) / BOWL[1])));
            draw(stem, easeOut(clamp((t - STEM[0]) / STEM[1])));
            if (t < BOWL[0] + BOWL[1]) requestAnimationFrame(frame); else finish();
        }
        intro.classList.add('is-playing');
        requestAnimationFrame(frame);
        setTimeout(open, OPEN_AT);
    })();
</script>
