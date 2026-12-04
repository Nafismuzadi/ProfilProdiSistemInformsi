<div id="offline" data-offline hidden
     data-src="{{ asset('lottie/offline.json') }}"
     data-wasm="{{ asset('lottie/dotlottie-player.wasm') }}"
     class="offline" role="alert" aria-live="assertive">
    <div class="offline-card">
        <p class="offline-title">Koneksi internet terputus</p>
        <canvas class="offline-canvas"></canvas>
        <p class="offline-text">Periksa jaringan Anda. Pemberitahuan ini akan hilang otomatis saat koneksi kembali.</p>
    </div>
</div>
