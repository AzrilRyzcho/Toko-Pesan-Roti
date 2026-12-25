{{-- Dijalankan di <head> sebelum halaman tampil, supaya tema gelap tidak berkedip putih dulu --}}
<script>
    try {
        document.documentElement.dataset.bsTheme = localStorage.getItem('theme') === 'dark' ? 'dark' : 'light';
    } catch (e) {}
</script>
