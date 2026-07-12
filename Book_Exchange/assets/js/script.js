document.addEventListener('DOMContentLoaded', () => {
  // auto-hide flash notifications
  const flash = document.getElementById('flash') || document.getElementById('dash-flash');
  if (flash) setTimeout(() => flash.remove(), 3500);

  // password emoji toggle (emoji only)
  document.querySelectorAll('.pw-field input').forEach(input => {
    const emoji = input.parentElement.querySelector('.pw-emoji');
    if (!emoji) return;
    emoji.addEventListener('click', () => {
      const isPw = input.type === 'password';
      input.type = isPw ? 'text' : 'password';
      emoji.textContent = isPw ? '👁️' : '🔒';
    });
  });

  // logout confirmation
  document.querySelectorAll('.logout-confirm').forEach(a => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
      }
    });
  });

  // Request modal — event delegation
  const modal = document.getElementById('request-modal');
  const reqTitle = document.getElementById('req-title');
  const reqBookId = document.getElementById('req-book-id');
  const reqCancel = document.getElementById('req-cancel');

  const main = document.querySelector('.dash-main') || document;
  main.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-request');
    if (!btn) return;
    const bookId = btn.getAttribute('data-book-id');
    const title = btn.getAttribute('data-book-title');
    if (!modal || !reqTitle || !reqBookId) return;

    reqBookId.value = bookId || '';
    reqTitle.textContent = title || '';
    modal.classList.remove('hidden');
    modal.setAttribute('aria-hidden', 'false');

    const textarea = modal.querySelector('textarea');
    if (textarea) textarea.focus();
  });

  if (reqCancel && modal) {
    reqCancel.addEventListener('click', () => {
      modal.classList.add('hidden');
      modal.setAttribute('aria-hidden', 'true');
    });
  }
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
      }
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
      modal.classList.add('hidden');
      modal.setAttribute('aria-hidden', 'true');
    }
  });
});