(function () {
    const bar = document.createElement('div');
    bar.id = 'kw-progress-bar';
    document.documentElement.appendChild(bar);

    function startProgress() {
        bar.classList.remove('kw-loading');
        void bar.offsetWidth;
        bar.classList.add('kw-loading');
    }

    function resetProgress() {
        bar.classList.remove('kw-loading');
    }

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) {
            return;
        }
        const link = e.target.closest('a[href]');
        if (!link) return;

        const href = link.getAttribute('href');
        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }
        startProgress();
    });

    document.addEventListener('submit', function (e) {
        if (!e.defaultPrevented) {
            startProgress();
        }
    });

    window.addEventListener('pageshow', resetProgress);
})();