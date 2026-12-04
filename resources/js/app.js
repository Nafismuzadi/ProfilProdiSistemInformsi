import { initOfflineOverlay } from './offline';

const root = document.documentElement;

function setTheme(isDark) {
    root.classList.toggle('dark', isDark);

    try {
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    } catch (e) {
        // abaikan jika localStorage tidak tersedia
    }
}

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        setTheme(!root.classList.contains('dark'));

        // Tutup menu burger setelah toggle (kalau tombolnya di dalam <details>).
        button.closest('details')?.removeAttribute('open');
    });
});

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    try {
        if (!localStorage.getItem('theme')) {
            root.classList.toggle('dark', event.matches);
        }
    } catch (e) {
        // abaikan
    }
});

// Splash screen: tampil sekali saat pertama kali masuk beranda.
const splash = document.querySelector('[data-splash]');

if (splash) {
    const canvas = splash.querySelector('.splash-canvas');
    const src = splash.dataset.src;
    const wasm = splash.dataset.wasm;

    const hideSplash = () => {
        splash.classList.add('is-done');

        try {
            localStorage.setItem('splash-seen', '1');
        } catch (e) {
            // abaikan
        }
    };

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let alreadySeen = false;

    try {
        alreadySeen = !!localStorage.getItem('splash-seen');
    } catch (e) {
        // abaikan
    }

    if (alreadySeen || reducedMotion || !canvas || !src) {
        hideSplash();
    } else {
        // Jaring pengaman: jangan biarkan pengunjung terjebak di overlay.
        const safety = window.setTimeout(hideSplash, 15000);

        import('@lottiefiles/dotlottie-web')
            .then(({ DotLottie }) => {
                // Pakai WASM lokal, jangan bergantung CDN.
                if (wasm) DotLottie.setWasmUrl(wasm);

                const animation = new DotLottie({
                    canvas,
                    src,
                    autoplay: true,
                    loop: false,
                });

                animation.addEventListener('complete', () => {
                    window.clearTimeout(safety);
                    hideSplash();
                });

                animation.addEventListener('loadError', () => {
                    window.clearTimeout(safety);
                    hideSplash();
                });
            })
            .catch(() => {
                window.clearTimeout(safety);
                hideSplash();
            });
    }
}

// Overlay saat internet terputus.
initOfflineOverlay();

// Overlay loading antar halaman.
// Muncul saat navigasi (klik link internal / submit form) bila load melewati
// ambang singkat, lalu hilang saat halaman baru selesai dimuat.
const pageLoading = document.querySelector('[data-page-loading]');

if (pageLoading) {
    const canvas = pageLoading.querySelector('.page-loading-canvas');
    const src = pageLoading.dataset.src;
    const wasm = pageLoading.dataset.wasm;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Jeda minimum agar animasi sempat terlihat walau halaman cepat siap.
    const MIN_VISIBLE = 450;
    const NAVIGATION_DELAY = 150;
    const SAFETY_TIMEOUT = 12000;

    let animation = null;
    let hideTimer = null;
    let safetyTimer = null;
    let shownAt = 0;

    const startAnimation = () => {
        if (animation || reducedMotion || !canvas || !src) return;

        import('@lottiefiles/dotlottie-web')
            .then(({ DotLottie }) => {
                if (wasm) DotLottie.setWasmUrl(wasm);

                animation = new DotLottie({
                    canvas,
                    src,
                    autoplay: true,
                    loop: true,
                });

                animation.addEventListener('load', () => {
                    pageLoading.classList.add('is-ready');
                });

                animation.addEventListener('loadError', () => {
                    animation = null;
                    pageLoading.classList.remove('is-ready');
                });
            })
            .catch(() => {
                // Biarkan fallback titik berdenyut tampil.
            });
    };

    const show = () => {
        window.clearTimeout(hideTimer);
        window.clearTimeout(safetyTimer);

        if (!pageLoading.classList.contains('is-visible')) {
            shownAt = Date.now();
        }

        pageLoading.classList.remove('is-hiding');
        pageLoading.classList.add('is-visible');
        startAnimation();

        // Pengaman: jangan biarkan overlay menutupi halaman selamanya.
        safetyTimer = window.setTimeout(hide, SAFETY_TIMEOUT);
    };

    const hide = () => {
        if (!pageLoading.classList.contains('is-visible')) return;

        window.clearTimeout(safetyTimer);

        const elapsed = Date.now() - shownAt;
        const wait = Math.max(0, MIN_VISIBLE - elapsed);

        window.clearTimeout(hideTimer);
        hideTimer = window.setTimeout(() => {
            pageLoading.classList.add('is-hiding');
            hideTimer = window.setTimeout(() => {
                pageLoading.classList.remove('is-visible', 'is-hiding');
            }, 300);
        }, wait);
    };

    const setFlag = () => {
        try {
            sessionStorage.setItem('page-loading', '1');
        } catch (e) {
            // abaikan
        }
    };

    // Halaman baru yang datang dari navigasi: overlay sudah tampil dari paint
    // pertama (inline script di <head>), jadi cukup animasikan lalu sembunyikan.
    if (document.documentElement.classList.contains('page-loading-active')) {
        document.documentElement.classList.remove('page-loading-active');
        show();
    }

    // Selesai dimuat: hilangkan overlay.
    if (document.readyState === 'complete') {
        hide();
    } else {
        window.addEventListener('load', hide, { once: true });
    }

    // Kembali dari back/forward cache: pastikan overlay tidak tersangkut.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            document.documentElement.classList.remove('page-loading-active');
            hide();
        }
    });

    // Navigasi berikutnya: tampilkan overlay setelah ambang singkat.
    let pendingTimer = null;

    const beginNavigation = () => {
        window.clearTimeout(pendingTimer);
        pendingTimer = window.setTimeout(() => {
            setFlag();
            show();
        }, NAVIGATION_DELAY);
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest('a[href]');
        if (!link) return;
        if (link.target && link.target !== '_self') return;
        if (link.hasAttribute('download')) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search) return;
        if (url.hash && url.pathname === window.location.pathname) return;

        beginNavigation();
    });

    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        beginNavigation();
    });

    // Navigasi benar-benar terjadi: batalkan timer pending.
    window.addEventListener('beforeunload', () => {
        window.clearTimeout(pendingTimer);
    });
}

// Tombol mengambang: sembunyi saat scroll ke atas, muncul saat scroll ke bawah.
document.querySelectorAll('[data-scroll-toggle]').forEach((el) => {
    let lastY = window.scrollY;

    window.addEventListener(
        'scroll',
        () => {
            const y = window.scrollY;
            const goingDown = y > lastY;

            el.classList.toggle('is-hidden', goingDown && y > 120);
            lastY = y;
        },
        { passive: true },
    );
});
