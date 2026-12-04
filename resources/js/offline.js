// Overlay saat internet terputus.
// Dipakai bersama oleh situs publik (resources/js/app.js) dan panel admin
// (resources/js/filament/admin.js), jadi markupnya cukup satu di masing-masing
// layout dengan atribut [data-offline].
//
// Panel admin memakai navigasi SPA Livewire yang mengganti isi <body>, jadi
// initOfflineOverlay() boleh dipanggil berkali-kali: listener window hanya
// dipasang sekali, lalu diarahkan ke elemen overlay yang sedang aktif.

let listenersBound = false;
let current = null;

// Cache modul + data animasi dipakai bersama semua overlay, supaya navigasi
// SPA tidak memicu unduhan ulang.
let cachedModule = null;
let cachedData = null;
let preloadPromise = null;

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Saat offline tidak ada fetch yang bisa diandalkan, jadi modul + WASM +
// data animasi diambil lebih dulu selagi masih online.
function preload(src, wasm) {
    if (preloadPromise || !src || prefersReducedMotion()) return preloadPromise;

    preloadPromise = import('@lottiefiles/dotlottie-web')
        .then(async (m) => {
            // Pakai WASM lokal, jangan bergantung CDN.
            if (wasm) m.DotLottie.setWasmUrl(wasm);
            await m.DotLottie.preload();

            const res = await fetch(src, { cache: 'force-cache' });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            cachedData = await res.json();
            cachedModule = m;
        })
        .catch((err) => {
            console.error('[offline] preload gagal:', err);
            preloadPromise = null;
        });

    return preloadPromise;
}

function createController(offline) {
    const canvas = offline.querySelector('.offline-canvas');
    const src = offline.dataset.src;
    const wasm = offline.dataset.wasm;

    let anim = null;

    const start = () => {
        if (anim || !cachedModule || !cachedData || !canvas) return;

        anim = new cachedModule.DotLottie({
            canvas,
            data: cachedData,
            autoplay: true,
            loop: true,
            renderConfig: { autoResize: true },
        });

        anim.addEventListener('loadError', (e) => {
            console.error('[offline] loadError:', e);
            anim = null;
            canvas.hidden = true;
        });
    };

    const show = () => {
        offline.hidden = false;
        offline.classList.remove('is-hiding');

        if (prefersReducedMotion() || !canvas || anim) return;

        canvas.hidden = false;

        if (cachedModule && cachedData) {
            start();
            return;
        }

        // Masih dalam proses preload: tunggu lalu mulai.
        preload(src, wasm)?.then(start);
    };

    const hide = () => {
        if (offline.hidden) return;

        offline.classList.add('is-hiding');
        window.setTimeout(() => {
            offline.hidden = true;
        }, 300);
    };

    return { show, hide, preload: () => preload(src, wasm) };
}

export function initOfflineOverlay() {
    const offline = document.querySelector('[data-offline]');

    if (!offline) return;

    // Elemen yang sama sudah disiapkan: jangan pasang ulang.
    if (current?.el === offline) return;

    const controller = createController(offline);
    current = { el: offline, ...controller };

    if (!listenersBound) {
        listenersBound = true;
        window.addEventListener('offline', () => current?.show());
        window.addEventListener('online', () => current?.hide());
    }

    // Kalau halaman dibuka saat sudah offline.
    if (!navigator.onLine) current.show();
    else current.preload(); // siapkan selagi masih online
}
