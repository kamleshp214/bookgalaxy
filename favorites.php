<?php
// favorites.php — User's favorite books + AJAX remove handler

$pageTitle = 'My Favorites';
require_once 'includes/functions.php';
requireLogin();

$userId = currentUserId();

// ── AJAX remove handler ───────────────────────────────────────
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) {
    header('Content-Type: application/json');
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        echo json_encode(['success' => false]);
        exit;
    }
    $bookId = (int)($_POST['book_id'] ?? 0);
    $ok     = removeFavorite($userId, $bookId);
    echo json_encode(['success' => $ok]);
    exit;
}

// ── Standard POST remove (non-AJAX fallback) ──────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_book_id'])) {
    verifyCsrf();
    $bookId = (int)$_POST['remove_book_id'];
    removeFavorite($userId, $bookId);
    setFlash('success', 'Removed from favorites.');
    header('Location: favorites.php');
    exit;
}

$favorites = getUserFavorites($userId);
$favCount  = count($favorites);

require_once 'includes/header.php';
?>

<main>

  <!-- ── Page Hero ─────────────────────────────────────────── -->
  <section class="page-hero">
    <div class="container">
      <h1>My Favorites</h1>
      <p>Your personally curated reading list — <?= $favCount ?> book<?= $favCount !== 1 ? 's' : '' ?> saved.</p>
    </div>
  </section>

  <!-- ── Favorites List ────────────────────────────────────── -->
  <section class="section-gap">
    <div class="container" style="max-width: 820px;">
      <?php renderFlash(); ?>

      <?php if (empty($favorites)): ?>
        <div class="empty-state">
          <div class="empty-icon" style="font-size:4rem; opacity:0.4;">♡</div>
          <h4>Your favorites list is empty</h4>
          <p>Start adding books you love — every book detail page has an "Add to Favorites" button.</p>
          <a href="books.php" class="btn-gold mt-3">Browse Books</a>
        </div>
      <?php else: ?>
        <div id="favorites-list">
          <?php foreach ($favorites as $book): ?>
            <div class="fav-row" id="fav-item-<?= (int)$book['id'] ?>">

              <!-- Cover -->
              <?php 
              $coverUrl = getBookCoverUrl($book);
              $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
              ?>
              
              <?php if ($hasCover): ?>
                <img src="<?= $coverUrl ?>" 
                     alt="<?= e($book['title']) ?>"
                     style="width:70px; height:95px; object-fit:cover; border-radius:10px; flex-shrink:0;"
                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'book-card-cover-placeholder\' style=\'width:70px; height:95px; font-size:1.8rem; border-radius:10px; flex-shrink:0;\'><svg width=\'36\' height=\'36\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'rgba(255,255,255,0.5)\' stroke-width=\'1.5\'><path d=\'M4 19.5A2.5 2.5 0 0 1 6.5 17H20\'></path><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z\'></path></svg></div>';">
              <?php else: ?>
                <div class="book-card-cover-placeholder"
                     style="width:70px; height:95px; font-size:1.8rem; border-radius:10px; flex-shrink:0;">
                  <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                  </svg>
                </div>
              <?php endif; ?>

              <!-- Info -->
              <div class="fav-info" style="flex:1;">
                <div class="fav-title"><?= e($book['title']) ?></div>
                <div class="fav-author">by <?= e($book['author']) ?></div>
                <div class="mt-1 d-flex flex-wrap gap-1">
                  <span class="badge-cat"><?= e($book['category']) ?></span>
                  <span class="badge-lang"><?= e($book['language']) ?></span>
                </div>
              </div>

              <!-- Actions -->
              <div class="d-flex flex-column gap-2 align-items-end" style="flex-shrink:0;">
                <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn-outline-gold" style="font-size:0.82rem; padding:0.35rem 0.9rem;">
                  View
                </a>
                <!-- Remove button — AJAX with form fallback -->
                <form method="POST" action="favorites.php" class="remove-fav-form" data-book-id="<?= (int)$book['id'] ?>">
                  <?= csrfField() ?>
                  <input type="hidden" name="remove_book_id" value="<?= (int)$book['id'] ?>">
                  <button type="submit" class="btn-danger-soft">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block; vertical-align:middle; margin-right:4px;">
                      <line x1="18" y1="6" x2="6" y2="18"></line>
                      <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    Remove
                  </button>
                </form>
              </div>

            </div>
          <?php endforeach; ?>
        </div>

        <hr class="divider-gold">
        <p style="color:var(--text-muted); font-size:0.9rem;">
          <?= $favCount ?> book<?= $favCount !== 1 ? 's' : '' ?> in your collection.
          <a href="books.php" style="color:var(--gold-dark);">Add more</a>
        </p>

      <?php endif; ?>
    </div>
  </section>

</main>

<script>
// AJAX remove for favorites list
document.querySelectorAll('.remove-fav-form').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const bookId  = this.dataset.bookId;
    const csrf    = this.querySelector('[name="csrf_token"]').value;
    const row     = document.getElementById('fav-item-' + bookId);

    const fd = new FormData();
    fd.append('book_id',    bookId);
    fd.append('csrf_token', csrf);

    fetch('favorites.php', {
      method: 'POST',
      body:   fd,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      if (data.success && row) {
        row.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
        row.style.opacity    = '0';
        row.style.transform  = 'translateX(40px)';
        setTimeout(function () {
          row.remove();
          const remaining = document.querySelectorAll('.fav-row').length;
          if (remaining === 0) location.reload();
        }, 360);
      }
    })
    .catch(function () { form.submit(); });
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
