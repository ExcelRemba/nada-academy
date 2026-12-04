(() => {
    const audio = document.querySelector('#background-music');
    const toggle = document.querySelector('#music-toggle');
    const player = toggle.closest('.music-player');
    const storageKey = 'nada-academy:music';
    let navigation;

    const saved = readPlayback();
    let position = saved?.position ?? 0;

    function readPlayback() {
        try {
            return JSON.parse(sessionStorage.getItem(storageKey));
        } catch {
            return null;
        }
    }

    function savePlayback() {
        try {
            sessionStorage.setItem(storageKey, JSON.stringify({
                playing: !audio.paused,
                position: position || audio.currentTime,
            }));
        } catch {
            // Musik dan navigasi tetap berfungsi jika penyimpanan sesi tidak tersedia.
        }
    }

    function syncButton() {
        const playing = !audio.paused;
        toggle.toggleAttribute('data-playing', playing);
        toggle.setAttribute('aria-label', (playing ? 'Jeda' : 'Putar') + ' Sampai Jadi Debu');
    }

    function play() {
        audio.play().catch(syncButton);
    }

    audio.addEventListener('loadedmetadata', () => {
        if (Number.isFinite(position) && position > 0 && position < audio.duration) {
            audio.currentTime = position;
        }
        position = 0;
    });
    audio.addEventListener('play', syncButton);
    audio.addEventListener('pause', syncButton);
    window.addEventListener('pagehide', savePlayback);

    toggle.addEventListener('click', () => {
        if (audio.paused) {
            play();
        } else {
            audio.pause();
        }
    });

    player.hidden = false;
    if (saved?.playing) {
        play();
    }

    async function visit(url, push) {
        navigation?.abort();
        const request = new AbortController();
        navigation = request;

        try {
            const response = await fetch(url, { signal: request.signal });
            if (!response.ok || !response.headers.get('Content-Type')?.includes('text/html')) {
                throw new Error('Halaman perlu dimuat secara penuh.');
            }

            const next = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextMain = next.querySelector('main');
            const nextNav = next.querySelector('.navbar');
            const nextFooter = next.querySelector('.footer');
            const finalUrl = new URL(response.url);
            if (!nextMain || !nextNav || !nextFooter || finalUrl.origin !== location.origin) {
                throw new Error('Susunan halaman berbeda.');
            }
            if (request.signal.aborted) return;

            if (push) {
                history.pushState(null, '', finalUrl);
            } else if (finalUrl.href !== location.href) {
                history.replaceState(null, '', finalUrl);
            }

            document.querySelector('.navbar').replaceWith(nextNav);
            document.querySelector('main').replaceWith(nextMain);
            document.querySelector('.footer').replaceWith(nextFooter);
            document.title = next.title;
            nextMain.focus({ preventScroll: true });
            window.scrollTo(0, 0);
        } catch {
            if (!request.signal.aborted) {
                if (push) location.assign(url);
                else location.reload();
            }
        } finally {
            if (navigation === request) navigation = null;
        }
    }

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 ||
            event.ctrlKey || event.metaKey || event.shiftKey || event.altKey ||
            (link.target && link.target !== '_self') || link.hasAttribute('download')) return;

        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || url.hash || link.getAttribute('href').startsWith('#')) return;

        event.preventDefault();
        visit(url, true);
    });

    window.addEventListener('popstate', () => visit(location.href, false));
})();
