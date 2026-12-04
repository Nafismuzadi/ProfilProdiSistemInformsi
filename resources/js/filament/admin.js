import { initOfflineOverlay } from '../offline';

initOfflineOverlay();

// Panel admin memakai navigasi SPA Livewire: isi <body> diganti tanpa reload,
// jadi overlay perlu disiapkan ulang setiap kali halaman berpindah.
document.addEventListener('livewire:navigated', () => initOfflineOverlay());
