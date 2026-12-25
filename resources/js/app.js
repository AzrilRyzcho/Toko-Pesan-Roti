// Toko Pesan Roti - JavaScript Bundle

// Import Bootstrap JS components
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// Import SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

// Import Chart.js
import Chart from 'chart.js/auto';
window.Chart = Chart;

// Global helpers
window.showAlert = (title, text, icon = 'info') => {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        confirmButtonColor: '#4a3728'
    });
};

// Tema gelap/terang. Pilihan diingat per browser, awalnya terang
const root = document.documentElement;
document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-theme-toggle]')) return;
    root.dataset.bsTheme = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem('theme', root.dataset.bsTheme); } catch (err) {}
});

// Laporan selalu dicetak dengan tema terang
let themeBeforePrint;
window.addEventListener('beforeprint', () => {
    themeBeforePrint = root.dataset.bsTheme;
    root.dataset.bsTheme = 'light';
});
window.addEventListener('afterprint', () => {
    root.dataset.bsTheme = themeBeforePrint;
});
