<script>
    (function() {
        function applyIcon() {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            document.querySelectorAll('.theme-toggle i').forEach(function(i) {
                i.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            });
        }
        document.querySelectorAll('.theme-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                localStorage.setItem('theme', next);
                applyIcon();
            });
        });
        applyIcon();
    })();
</script>