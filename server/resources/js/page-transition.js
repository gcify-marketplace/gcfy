// Global slow-connection buffer + covered arrival fade. Plain JS, no library.
//
// Behavior:
// - Every navigation: #gcfy-cover-guard (inline in <head>) adds .gcfy-covered to <html> if the previous page
//   actually showed the buffer. This page's loader component then starts fully covered with dots.
// - On DOMContentLoaded (+ first paint) the covered class is removed and the overlay fades out over 500ms.
//   Fast navigations never cover; only the gentle 400ms main fade-in from the loader component's <style> runs.
// - On leaving via internal link/submit, we wait 500ms invisibly; only a stalled navigation gets the white buffer + dots.
//
// Debug switch: append ?noloader=1 to any URL, or set localStorage 'gcfy-no-loader' to '1'.
// With either set, this script does nothing at all. Clear with: localStorage.removeItem('gcfy-no-loader').
(() => {
    const params = new URLSearchParams(window.location.search);
    let noLoader = params.get('noloader') === '1';
    try { noLoader = noLoader || window.localStorage.getItem('gcfy-no-loader') === '1'; } catch (e) { /* storage blocked */ }
    if (noLoader) return;

    const overlay = document.getElementById('page-loader');
    if (!overlay) return; // /dashboard: no overlay; pages behave normally and no errors are thrown.
    const dots = overlay.querySelector('[data-dots]');

    const BUFFER_MS = 500;      // invisible wait before the buffer appears
    const FADE_MS = 150;        // fade in duration for the leaving buffer
    const COVER_FADE_MS = 500;  // fade out duration for a covered arrival
    const SAFETY_MS = 8000;     // never keep the leaving buffer up longer than this
    const MAX_COVER_MS = 3000;  // hard cap for the covered state on a new page

    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return; // no fades, no dots, no cover

    let armTimer = null;
    const cancelArm = () => {
        if (armTimer !== null) {
            window.clearTimeout(armTimer);
            armTimer = null;
        }
    };

    // Arrival: if covered, fade the overlay away after DOMContentLoaded and the first paint.
    const arrive = () => {
        const html = document.documentElement;
        if (!html.classList.contains('gcfy-covered')) return;
        const uncover = () => {
            html.classList.remove('gcfy-covered');
            overlay.style.transitionDuration = COVER_FADE_MS + 'ms';
        };
        const onPaint = () => requestAnimationFrame(() => requestAnimationFrame(uncover));
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', onPaint);
        } else {
            onPaint();
        }
        window.setTimeout(uncover, MAX_COVER_MS); // never stay covered
    };
    arrive();

    // Arm the buffer: only if navigation stalls past BUFFER_MS does the overlay show.
    const show = () => {
        armTimer = null;
        overlay.style.transitionDuration = FADE_MS + 'ms';
        overlay.classList.replace('opacity-0', 'opacity-100');
        if (dots) dots.classList.replace('opacity-0', 'opacity-100');
        sessionStorage.setItem('gcfy-leaving', String(Date.now())); // read by #gcfy-cover-guard on the next page
        window.setTimeout(() => {
            overlay.classList.replace('opacity-100', 'opacity-0');
            sessionStorage.removeItem('gcfy-leaving');
        }, SAFETY_MS);
    };
    // Re-check on the next tick: a later listener may still call preventDefault().
    const arm = (event) => {
        cancelArm();
        window.setTimeout(() => {
            if (event && event.defaultPrevented) return;
            armTimer = window.setTimeout(show, BUFFER_MS);
        }, 0);
    };

    // Internal link clicks.
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest('a[href]');
        if (!link) return;
        const raw = link.getAttribute('href') || '';
        if (link.target === '_blank' || link.hasAttribute('download') || link.closest('[data-no-transition]')) return;
        if (/^(mailto:|tel:|javascript:)/i.test(raw)) return;
        let url;
        try { url = new URL(link.href, window.location.href); } catch (e) { return; }
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return; // hash-only
        arm(event);
    });

    // Page-navigating form submits (Alpine preventDefault forms are ignored).
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        if (event.target.closest('[data-no-transition]')) return;
        arm(event);
    });

    // Once the old page starts unloading, its pending buffer is irrelevant.
    window.addEventListener('pagehide', cancelArm);

    // Back/forward from the browser cache: drop overlay and cover instantly.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            cancelArm();
            document.documentElement.classList.remove('gcfy-covered');
            overlay.classList.replace('opacity-100', 'opacity-0');
            if (dots) dots.classList.replace('opacity-100', 'opacity-0');
        }
    });
})();
