// assets/js/main.js — Book Galaxy

document.addEventListener('DOMContentLoaded', function () {

  // ── Auto-dismiss alerts after 4 seconds ──────────────────
  const alerts = document.querySelectorAll('.alert.alert-dismissible');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      if (bsAlert) bsAlert.close();
    }, 4000);
  });

  // ── Favorite toggle via AJAX ──────────────────────────────
  const favBtn = document.getElementById('fav-toggle-btn');
  if (favBtn) {
    favBtn.addEventListener('click', function (e) {
      e.preventDefault();
      
      const bookId  = this.dataset.bookId;
      const action  = this.dataset.action;
      const csrf    = this.dataset.csrf;

      const formData = new FormData();
      formData.append('book_id',    bookId);
      formData.append('action',     action);
      formData.append('csrf_token', csrf);

      fetch('book.php?id=' + bookId, {
        method: 'POST',
        body:   formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          if (data.action === 'add') {
            favBtn.dataset.action = 'remove';
            favBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg> Remove from Favorites';
            favBtn.classList.remove('btn-outline-gold');
            favBtn.classList.add('btn-gold');
          } else {
            favBtn.dataset.action = 'add';
            favBtn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg> Add to Favorites';
            favBtn.classList.remove('btn-gold');
            favBtn.classList.add('btn-outline-gold');
          }
        } else {
          if (data.redirect) {
            window.location.href = data.redirect;
          }
        }
      })
      .catch(function () {
        favBtn.closest('form') && favBtn.closest('form').submit();
      });
    });
  }

  // ── Highlight active nav link ─────────────────────────────
  const currentPath = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.navbar-galaxy .nav-link').forEach(function (link) {
    const href = link.getAttribute('href');
    if (href && href === currentPath) {
      link.classList.add('active');
    }
  });

});
