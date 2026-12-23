<script>
    (function () {
        try {
            const stored = localStorage.getItem('setupspace-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = stored === 'light' || stored === 'dark'
                ? stored
                : (prefersDark ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', theme === 'dark');
        } catch (e) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>