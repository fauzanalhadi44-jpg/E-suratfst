
(function () {
    var sidebar = document.querySelector('.sidebar');
    var menuButton = document.querySelector('.burger');
    var closeButton = document.querySelector('.sidebar-close');
    var backdrop = document.querySelector('.sidebar-backdrop');
    var mobile = window.matchMedia('(max-width: 860px)');

    function setMenu(open, returnFocus) {
        if (!sidebar || !menuButton) return;

        open = Boolean(open && mobile.matches);

        sidebar.classList.toggle('open', open);
        document.body.classList.toggle('menu-open', open);
        menuButton.setAttribute('aria-expanded', String(open));

        if (backdrop) backdrop.hidden = !open;
        if (open && closeButton) closeButton.focus();

        if (!open && returnFocus && mobile.matches) {
            menuButton.focus();
        }
    }

    document.addEventListener('click', function (e) {
        if (!(e.target instanceof Element) || e.defaultPrevented) return;

        var printButton = e.target.closest('[data-print]');
        if (printButton) window.print();

        if (!sidebar || !menuButton) return;

        if (e.target.closest('.burger')) {
            setMenu(!sidebar.classList.contains('open'), true);
            return;
        }

        if (e.target.closest('.sidebar-close, .sidebar-backdrop')) {
            setMenu(false, true);
            return;
        }

        if (e.target.closest('.sidebar nav a')) {
            setMenu(false, false);
            return;
        }

        if (e.target.closest('.sidebar form button[type="submit"]')) {
            setMenu(false, false);
            return;
        }

        if (
            sidebar.classList.contains('open') &&
            !e.target.closest('.sidebar')
        ) {
            setMenu(false, true);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (
            e.key === 'Escape' &&
            sidebar &&
            sidebar.classList.contains('open')
        ) {
            setMenu(false, true);
        }
    });

    function resetOnDesktop() {
        if (!mobile.matches) setMenu(false, false);
    }

    if (mobile.addEventListener) {
        mobile.addEventListener('change', resetOnDesktop);
    } else if (mobile.addListener) {
        mobile.addListener(resetOnDesktop);
    }

    document.addEventListener('submit', function (e) {
        if (
            e.defaultPrevented ||
            !(e.target instanceof HTMLFormElement)
        ) return;

        var message = e.target.getAttribute('data-confirm');

        if (message && !confirm(message)) {
            e.preventDefault();
        }
    });
})();
