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
const offline = document.querySelector('[data-offline]');

if (offline) {
    const canvas = offline.querySelector('.offline-canvas');
    const src = offline.dataset.src;
    const wasm = offline.dataset.wasm;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let anim = null;
    let mod = null; // modul dotlottie yang sudah diimpor
    let data = null; // JSON animasi yang sudah diambil
    let preloadPromise = null;

    // Saat offline tidak ada fetch yang bisa diandalkan, jadi modul + WASM +
    // data animasi diambil lebih dulu selagi masih online.
    const preload = () => {
        if (preloadPromise || !src || reduced) return preloadPromise;

        preloadPromise = import('@lottiefiles/dotlottie-web')
            .then(async (m) => {
                // Pakai WASM lokal, jangan bergantung CDN.
                if (wasm) m.DotLottie.setWasmUrl(wasm);
                await m.DotLottie.preload();

                const res = await fetch(src, { cache: 'force-cache' });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                data = await res.json();
                mod = m;
            })
            .catch((err) => {
                console.error('[offline] preload gagal:', err);
                preloadPromise = null;
            });

        return preloadPromise;
    };

    const show = () => {
        offline.hidden = false;
        offline.classList.remove('is-hiding');

        if (reduced || !canvas || anim) return;

        canvas.hidden = false;

        const start = () => {
            if (anim || !mod || !data) return;

            anim = new mod.DotLottie({
                canvas,
                data,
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

        if (mod && data) {
            start();
            return;
        }

        // Masih dalam proses preload: tunggu lalu mulai.
        preload()?.then(start);
    };

    const hide = () => {
        if (offline.hidden) return;

        offline.classList.add('is-hiding');
        window.setTimeout(() => {
            offline.hidden = true;
        }, 300);
    };

    window.addEventListener('offline', show);
    window.addEventListener('online', hide);

    // Kalau halaman dibuka saat sudah offline.
    if (!navigator.onLine) show();
    else preload(); // siapkan selagi masih online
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
