{{--
    Google Analytics 4, loaded only after the visitor accepts. Until then no Google script or cookie
    reaches the browser. The choice is kept in localStorage; the footer link reopens the banner.
--}}
@php($gaId = setting('analytics_ga4_id'))
@if ($gaId && app()->isProduction())
    <div id="fr-consent" hidden role="dialog" aria-live="polite" aria-label="Aviso de cookies"
         class="on-dark fixed inset-x-2 bottom-2 z-40 mx-auto flex max-w-[640px] flex-col gap-3 bg-ink-2 p-4 text-bone shadow-[4px_4px_0_var(--color-drop)] sm:flex-row sm:items-center sm:gap-5">
        <p class="m-0 text-sm text-bone-2">Usamos Google Analytics para saber qué se lee y mejorar el sitio. Solo se activa si aceptas.</p>
        <div class="flex shrink-0 gap-2">
            <button type="button" data-consent="denied" class="btn btn-thin border-ash text-bone">NO, GRACIAS</button>
            <button type="button" data-consent="granted" class="btn btn-light">ACEPTAR</button>
        </div>
    </div>
    <script>
        (function () {
            var KEY = 'fr-analytics', ID = @json($gaId), banner = document.getElementById('fr-consent'), loaded = false;

            function load() {
                if (loaded) return;
                loaded = true;
                window.dataLayer = window.dataLayer || [];
                window.gtag = function () { dataLayer.push(arguments); };
                gtag('js', new Date());
                gtag('config', ID);
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(ID);
                document.head.appendChild(s);
            }

            function choose(value) {
                try { localStorage.setItem(KEY, value); } catch (e) {}
                banner.hidden = true;
                if (value === 'granted') load();
                else if (loaded) location.reload(); // withdrawing consent: reload without the script
            }

            banner.addEventListener('click', function (e) {
                var value = e.target.closest('[data-consent]')?.dataset.consent;
                if (value) choose(value);
            });

            document.addEventListener('click', function (e) {
                if (e.target.closest('[data-open-consent]')) { e.preventDefault(); banner.hidden = false; }
            });

            var saved = null;
            try { saved = localStorage.getItem(KEY); } catch (e) {}
            if (saved === 'granted') load();
            else if (saved !== 'denied') banner.hidden = false;
        })();
    </script>
@endif
