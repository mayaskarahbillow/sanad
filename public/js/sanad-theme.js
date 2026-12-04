// Store the user's theme choice in this browser.
(function () {
    var key = 'sanad-theme';
    var saved = 'light';
    try { saved = localStorage.getItem(key) || 'light'; } catch (error) {}
    function apply(theme) {
        theme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.dataset.theme = theme;
        if (document.body && document.body.classList.contains('sanad-dashboard')) {
            document.body.classList.toggle('dark-mode', theme === 'dark');
        }
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.setAttribute('aria-pressed', String(theme === 'dark'));
            button.textContent = theme === 'dark' ? button.dataset.lightLabel : button.dataset.darkLabel;
        });
    }
    apply(saved);
    document.addEventListener('DOMContentLoaded', function () {
        apply(document.documentElement.dataset.theme);
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                try { localStorage.setItem(key, theme); } catch (error) {}
                apply(theme);
            });
        });
    });
})();
