
(function () {
  'use strict';

  const modal = document.getElementById('logoutConfirmModal');
  const cancel = document.getElementById('logoutCancelBtn');

  if (!modal || !cancel) return;

  let previousFocus = null;

  function openModal() {
    previousFocus = document.activeElement;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    cancel.focus();
  }

  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';

    if (previousFocus && typeof previousFocus.focus === 'function') {
      previousFocus.focus();
    }
  }

  document.addEventListener('submit', function (event) {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) ||
        !form.matches('[data-logout-trigger]')) return;

    event.preventDefault();
    event.stopImmediatePropagation();
    openModal();
  }, true);

  cancel.addEventListener('click', closeModal);

  modal.addEventListener('click', function (event) {
    if (event.target === modal) closeModal();
  });

  document.addEventListener('keydown', function (event) {
    if (!modal.classList.contains('active')) return;

    if (event.key === 'Escape') closeModal();

    if (event.key === 'Tab') {
      const buttons = Array.from(
        modal.querySelectorAll('button:not([disabled])')
      );

      const first = buttons[0];
      const last = buttons[buttons.length - 1];

      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });
})();
