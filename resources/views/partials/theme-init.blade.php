<script>
    // Terapkan tema sebelum halaman dirender (mencegah kedipan)
    (function() {
        var t = localStorage.getItem('theme') ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-bs-theme', t);
    })();
</script>