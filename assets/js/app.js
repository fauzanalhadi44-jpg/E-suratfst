// Navigasi mobile SuratFST. Tidak mengubah autentikasi atau proses surat.
(function () {
  var sidebar = document.querySelector('.sidebar');
  var menuButton = document.querySelector('.burger');
  var closeButton = document.querySelector('.sidebar-close');
  var backdrop = document.querySelector('.sidebar-backdrop');
  var mobile = window.matchMedia(
    'screen and (max-width: 860px), screen and (orientation: portrait) and (max-width: 1400px), screen and (any-pointer: coarse) and (max-width: 1400px)'
  );

  // Tetap cocok dengan header versi lama maupun versi responsif.
  if (sidebar && menuButton) {
    document.documentElement.classList.add('surat-app');
    if (!sidebar.id) sidebar.id = 'sidebar';
    menuButton.setAttribute('aria-controls', sidebar.id);
    menuButton.setAttribute('aria-expanded', 'false');
    if (!closeButton) {
      closeButton = document.createElement('button');
      closeButton.type = 'button';
      closeButton.className = 'sidebar-close';
      closeButton.setAttribute('aria-label', 'Tutup menu');
      closeButton.textContent = '×';
      sidebar.prepend(closeButton);
    }
    if (!backdrop) {
      backdrop = document.createElement('button');
      backdrop.type = 'button';
      backdrop.className = 'sidebar-backdrop';
      backdrop.setAttribute('aria-label', 'Tutup menu');
      backdrop.hidden = true;
      sidebar.after(backdrop);
    }
  }

  // Gunakan ukuran layar asli jika browser mengungkapkannya.
  // Jika tidak, CSS menyediakan ukuran responsif sebagai cadangan.
  function updateFontSize() {
    var root = document.documentElement;
    root.style.removeProperty('--surat-font-size');
    if (!sidebar || !mobile.matches || window.innerWidth <= 600) return;
    var screenWidth = window.screen && window.screen.width;
    if (screenWidth > 0 && screenWidth < window.innerWidth * .9) {
      var scale = Math.min(3.5, Math.max(1, window.innerWidth / screenWidth));
      root.style.setProperty('--surat-font-size', (16 * scale) + 'px');
    }
  }
  if (sidebar) {
    updateFontSize();
    window.addEventListener('resize', updateFontSize);
  }

  function setMenu(open, returnFocus) {
    if (!sidebar || !menuButton) return;
    open = Boolean(open && mobile.matches);
    sidebar.classList.toggle('open', open);
    document.body.classList.toggle('menu-open', open);
    menuButton.setAttribute('aria-expanded', String(open));
    if (backdrop) backdrop.hidden = !open;
    if (open && closeButton) closeButton.focus();
    if (!open && returnFocus && mobile.matches) menuButton.focus();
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

    // Setelah menu dipilih, tutup panel agar halaman berikutnya penuh.
    if (e.target.closest('.sidebar nav a')) {
      setMenu(false, false);
      return;
    }

    // Logout tetap dikendalikan oleh form atau modal akun yang sudah ada.
    if (e.target.closest('.sidebar form button[type="submit"]')) {
      setMenu(false, false);
      return;
    }

    if (sidebar.classList.contains('open') && !e.target.closest('.sidebar')) {
      setMenu(false, true);
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
      setMenu(false, true);
    }
  });

  function resetOnDesktop() {
    if (!mobile.matches) setMenu(false, false);
  }
  if (mobile.addEventListener) mobile.addEventListener('change', resetOnDesktop);
  else if (mobile.addListener) mobile.addListener(resetOnDesktop);

  // Pertahankan konfirmasi form asli di halaman tanpa modal logout.
  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented || !(e.target instanceof HTMLFormElement)) return;
    var message = e.target.getAttribute('data-confirm');
    if (message && !confirm(message)) e.preventDefault();
  });
})();
