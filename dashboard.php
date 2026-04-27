<?php
// dashboard.php — Logged-in user dashboard

$pageTitle = 'Dashboard';
require_once 'includes/functions.php';
requireLogin();

$userId      = currentUserId();
$userName    = currentUserName();
$favorites   = getUserFavorites($userId);
$favCount    = count($favorites);

// Recently viewed — stored in session as array of book IDs
$recentIds   = array_slice(array_reverse($_SESSION['recent_books'] ?? []), 0, 4);
$recentBooks = [];
foreach ($recentIds as $rid) {
    $b = getBookById((int)$rid);
    if ($b) $recentBooks[] = $b;
}

require_once 'includes/header.php';
?>

<main>

  <!-- ── Page Hero ─────────────────────────────────────────── -->
  <section class="page-hero">
    <div class="container">
      <h1>Hello, <?= $userName ?></h1>
      <p>Welcome to your personal dashboard on Book Galaxy.</p>
    </div>
  </section>

  <!-- ── Stats Bar ─────────────────────────────────────────── -->
  <section style="padding: 2.5rem 0; background: var(--cream);">
    <div class="container">
      <?php renderFlash(); ?>
      <div class="row g-3 justify-content-center">
        <div class="col-6 col-md-3">
          <div class="stat-card">
            <div class="stat-num"><?= $favCount ?></div>
            <div class="stat-label">Favourite Books</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="stat-card">
            <div class="stat-num"><?= count($recentBooks) ?></div>
            <div class="stat-label">Recently Viewed</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container section-gap">
    <div class="row g-5">

      <!-- ── Favorites ─────────────────────────────────────── -->
      <div class="col-lg-7">
        <h2 class="section-heading">My Favorites</h2>

        <?php if (empty($favorites)): ?>
          <div class="empty-state">
            <div class="empty-icon" style="font-size:4rem; opacity:0.4;">♡</div>
            <h4>No favorites yet</h4>
            <p>Browse books and add ones you love to your favorites.</p>
            <a href="books.php" class="btn-gold mt-3">Browse Books</a>
          </div>
        <?php else: ?>
          <?php foreach (array_slice($favorites, 0, 5) as $book): ?>
            <div class="fav-row">
              <?php 
              $coverUrl = getBookCoverUrl($book);
              $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
              ?>
              
              <?php if ($hasCover): ?>
                <img src="<?= $coverUrl ?>" 
                     alt="<?= e($book['title']) ?>"
                     style="width:64px; height:86px; object-fit:cover; border-radius:8px; flex-shrink:0;"
                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'book-card-cover-placeholder\' style=\'width:64px; height:86px; font-size:1.5rem; border-radius:8px; flex-shrink:0;\'><svg width=\'32\' height=\'32\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'rgba(255,255,255,0.5)\' stroke-width=\'1.5\'><path d=\'M4 19.5A2.5 2.5 0 0 1 6.5 17H20\'></path><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z\'></path></svg></div>';">
              <?php else: ?>
                <div class="book-card-cover-placeholder" style="width:64px; height:86px; font-size:1.5rem; border-radius:8px; flex-shrink:0;">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                  </svg>
                </div>
              <?php endif; ?>
              <div class="fav-info">
                <div class="fav-title"><?= e($book['title']) ?></div>
                <div class="fav-author">by <?= e($book['author']) ?></div>
                <span class="tag-pill" style="margin-top:0.4rem;"><?= e($book['category']) ?></span>
              </div>
              <div class="d-flex flex-column gap-2 align-items-end">
                <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn-outline-gold" style="font-size:0.82rem; padding:0.35rem 0.9rem; white-space:nowrap;">View</a>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if ($favCount > 5): ?>
            <a href="favorites.php" class="btn-outline-gold mt-2">View All <?= $favCount ?> Favorites &rarr;</a>
          <?php else: ?>
            <a href="favorites.php" class="btn-outline-gold mt-2">Manage Favorites &rarr;</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>

      <!-- ── Recently Viewed ───────────────────────────────── -->
      <div class="col-lg-5">
        <h2 class="section-heading">Recently Viewed</h2>

        <?php if (empty($recentBooks)): ?>
          <div class="empty-state">
            <div class="empty-icon" style="font-size:4rem; opacity:0.4;">⌚</div>
            <h4>Nothing here yet</h4>
            <p>Books you view will appear here.</p>
          </div>
        <?php else: ?>
          <?php foreach ($recentBooks as $book): ?>
            <div class="fav-row" style="padding:0.8rem 1.2rem;">
              <?php 
              $coverUrl = getBookCoverUrl($book);
              $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
              ?>
              
              <?php if ($hasCover): ?>
                <img src="<?= $coverUrl ?>" 
                     alt="<?= e($book['title']) ?>"
                     style="width:52px; height:70px; object-fit:cover; border-radius:6px; flex-shrink:0;"
                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'book-card-cover-placeholder\' style=\'width:52px; height:70px; font-size:1.3rem; border-radius:6px; flex-shrink:0;\'><svg width=\'24\' height=\'24\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'rgba(255,255,255,0.5)\' stroke-width=\'1.5\'><path d=\'M4 19.5A2.5 2.5 0 0 1 6.5 17H20\'></path><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z\'></path></svg></div>';">
              <?php else: ?>
                <div class="book-card-cover-placeholder" style="width:52px; height:70px; font-size:1.3rem; border-radius:6px; flex-shrink:0;">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                  </svg>
                </div>
              <?php endif; ?>
              <div class="fav-info">
                <div class="fav-title" style="font-size:0.95rem;"><?= e($book['title']) ?></div>
                <div class="fav-author" style="font-size:0.8rem;">by <?= e($book['author']) ?></div>
              </div>
              <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn-outline-gold" style="font-size:0.8rem; padding:0.3rem 0.8rem;">View</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <hr class="divider-gold">
        <a href="books.php" class="btn-gold mt-2">Discover More Books</a>
      </div>

    </div>
  </div>

</main>

<?php require_once 'includes/footer.php'; ?>
