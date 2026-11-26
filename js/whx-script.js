(() => {

    const popup = document.getElementById('whxPopup');
    if (!popup) return;

    const storageKey = 'axis-whx-2027';
    const openDelay = 1000;
    const lockTime = 5000;
    const closeTime = 400;
    const preview = new URLSearchParams(window.location.search).has('whx-preview');
    const card = popup.querySelector('.whx-card');
    const closeButton = popup.querySelector('.whx-close');
    const overlay = popup.querySelector('.whx-overlay');
    const root = document.documentElement;
    let locked = true;
    let isOpen = false;
    let lastFocus = null;

    const readSeen = () => {
        try {
            return window.sessionStorage.getItem(storageKey) === 'seen';
        } catch (error) {
            return false;
        }
    };

    const markSeen = () => {
        try {
            window.sessionStorage.setItem(storageKey, 'seen');
        } catch (error) {}
    };

    if (readSeen() && !preview) return;

    const lockPage = (state) => {
        
        if (state) {
            root.style.setProperty(
                '--whx-scrollbar',
                `${window.innerWidth - root.clientWidth}px`,
            );
        }

        root.classList.toggle('whx-lock', state);

    };

    const unlock = () => {
        locked = false;
        closeButton.disabled = false;
        popup.classList.add('is-unlocked');
    };

    const open = () => {

        if (isOpen) return;

        isOpen = true;
        markSeen();
        lastFocus = document.activeElement;
        lockPage(true);

        popup.hidden = false;
        void popup.offsetWidth;
        popup.classList.add('is-open', 'is-playing');
        card.focus({ preventScroll: true });
        window.setTimeout(unlock, lockTime);

    };

    const close = () => {

        if (!isOpen || locked) return;

        isOpen = false;
        popup.classList.remove('is-open');
        lockPage(false);

        window.setTimeout(() => {
            popup.hidden = true;
            popup.classList.remove('is-playing', 'is-unlocked');
        }, closeTime);

        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus({ preventScroll: true });
        }

    };

    const trapFocus = (event) => {

        const items = [card, ...(closeButton.disabled ? [] : [closeButton])];
        const index = items.indexOf(document.activeElement);

        event.preventDefault();

        if (index === -1) {
            items[0].focus({ preventScroll: true });
            return ;
        }

        const next = event.shiftKey ? items[(index - 1 + items.length) % items.length] : items[(index + 1) % items.length];
        next.focus({ preventScroll: true });

    };

    window.addEventListener('keydown', (event) => {

        if (!isOpen) return;

        if (event.key === 'Escape' || event.key === 'Esc') {
            event.preventDefault();
            event.stopImmediatePropagation();
            close();
            return ;
        }

        if (event.key === 'Tab') {
            event.stopImmediatePropagation();
            trapFocus(event);
        }

    }, true);

    overlay.addEventListener('click', close);
    closeButton.addEventListener('click', close);

    const schedule = () => window.setTimeout(open, openDelay);

    if (document.visibilityState === 'visible') {
        schedule();
    } else {

        const onVisible = () => {

            if (document.visibilityState !== 'visible') return;

            document.removeEventListener('visibilitychange', onVisible);
            schedule();

        };

        document.addEventListener('visibilitychange', onVisible);

    }

})();