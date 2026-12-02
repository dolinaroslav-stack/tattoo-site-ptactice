// Смена темы: чёрная <-> белая, выбор запоминается в браузере
(function () {
    var root = document.documentElement;
    var btn = document.getElementById('themeToggle');

    function currentTheme() {
        return root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
    }

    function syncLabel() {
        if (!btn) return;
        btn.textContent = currentTheme() === 'dark' ? 'белый фон' : 'чёрный фон';
    }

    if (btn) {
        btn.addEventListener('click', function () {
            var next = currentTheme() === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            syncLabel();
        });
        syncLabel();
    }

    // Увеличение фото по клику
    document.querySelectorAll('[data-full]').forEach(function (img) {
        img.addEventListener('click', function () {
            var box = document.createElement('div');
            box.className = 'lightbox';
            box.innerHTML = '<img src="' + img.dataset.full + '" alt="">';
            box.addEventListener('click', function () { box.remove(); });
            document.body.appendChild(box);
        });
    });
})();
