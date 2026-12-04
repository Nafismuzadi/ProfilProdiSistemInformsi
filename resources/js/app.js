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
