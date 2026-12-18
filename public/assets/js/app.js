document.addEventListener('DOMContentLoaded', () => {
  // Fallback for any legacy modal triggers using data-modal-open
  document.querySelectorAll('[data-modal-open]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-modal-open');
      const modalEl = document.getElementById(targetId);
      if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    });
  });
});
