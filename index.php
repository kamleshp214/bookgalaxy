<?php
// index.php — Homepage

$pageTitle = 'Home';
require_once 'includes/functions.php';
startSession();

// Handle hero search redirect
if (!empty($_GET['q'])) {
    $q = urlencode(trim($_GET['q']));
    header("Location: books.php?search={$q}");
    exit;
}

$popularBooks  = getPopularBooks(8);
$categories    = getCategories();

$categoryIcons = [
    'Fiction'                      => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
    'Non-Fiction'                  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
    'Poetry'                       => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle></svg>',
    'Educational / Course Related' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>',
    'Hindi Literature'             => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
];

require_once 'includes/header.php';
?>

<main>

  <!-- ── Hero Section ──────────────────────────────────────── -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content col-lg-8 col-xl-7">

        <p class="tag-pill mb-3" style="color: rgba(201,168,76,0.9);">Welcome to the Library</p>

        <h1 class="hero-title">
          Book<span>Galaxy</span>
        </h1>
        <p class="hero-tagline">Discover Worlds Between Pages</p>

        <!-- Search Bar -->
        <form action="index.php" method="GET">
          <div class="hero-search-wrap">
            <input type="text" name="q"
                   placeholder="Search by title or author..."
                   value="<?= e($_GET['q'] ?? '') ?>"
                   autocomplete="off">
            <button type="submit">Search</button>
          </div>
        </form>

        <div class="mt-4 d-flex flex-wrap gap-3">
          <a href="books.php" class="btn-gold">Browse All Books</a>
          <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn-outline-gold" style="background:rgba(253,248,239,0.1); color:#fff; border-color:rgba(253,248,239,0.5);">Join Free</a>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </section>
  <!-- ── End Hero ──────────────────────────────────────────── -->

  <!-- ── Featured Categories ───────────────────────────────── -->
  <section class="section-gap" style="background: var(--cream);">
    <div class="container">
      <h2 class="section-heading">Browse by Category</h2>
      <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
          <div class="col-6 col-sm-4 col-lg-2-4">
            <a href="books.php?category=<?= urlencode($cat) ?>" class="category-card">
              <div class="cat-icon"><?= $categoryIcons[$cat] ?? '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>' ?></div>
              <div class="cat-name"><?= e($cat) ?></div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <!-- ── End Categories ────────────────────────────────────── -->

  <hr class="divider-gold m-0">

  <!-- ── Popular Books ──────────────────────────────────────── -->
  <section class="section-gap">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="section-heading mb-0">Popular Books</h2>
        <a href="books.php" class="btn-outline-gold" style="font-size:0.9rem;">View All</a>
      </div>

      <?php if (empty($popularBooks)): ?>
        <p class="text-muted">No books found in the library yet.</p>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($popularBooks as $book): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
              <div class="book-card">

                <?php 
                $coverUrl = getBookCoverUrl($book);
                $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
                ?>
                
                <?php if ($hasCover): ?>
                  <img src="<?= $coverUrl ?>"
                       alt="<?= e($book['title']) ?>"
                       class="book-card-cover" 
                       loading="lazy"
                       onerror="this.onerror=null; this.src='assets/images/default_cover.jpg';">
                <?php else: ?>
                  <div class="book-card-cover-placeholder">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                      <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                      <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                  </div>
                <?php endif; ?>

                <div class="book-card-body">
                  <span class="book-card-category"><?= e($book['category']) ?></span>
                  <h3 class="book-card-title"><?= e($book['title']) ?></h3>
                  <p class="book-card-author">by <?= e($book['author']) ?></p>
                  <p class="book-card-desc"><?= e($book['description']) ?></p>
                  <div class="book-card-footer">
                    <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn-gold" style="font-size:0.88rem; padding:0.5rem 1.2rem;">
                      View Details
                    </a>
                  </div>
                </div>

              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <!-- ── End Popular Books ─────────────────────────────────── -->

  <hr class="divider-gold m-0">

  <!-- ── CTA Banner ────────────────────────────────────────── -->
  <section class="section-gap" style="background: linear-gradient(135deg, #1a1208 0%, #3c230a 100%);">
    <div class="container text-center">
      <h2 style="color: var(--gold-light); font-size: 2rem;">Ready to Explore?</h2>
      <p style="color: rgba(253,248,239,0.75); margin: 1rem 0 2rem; font-size: 1.05rem;">
        Over <?= count($popularBooks) ?> books waiting for you across five unique categories.
      </p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="books.php" class="btn-gold">Browse Full Library</a>
        <?php if (!isLoggedIn()): ?>
          <a href="register.php" class="btn-outline-gold" style="color: var(--gold-light); border-color: var(--gold);">
            Create Free Account
          </a>
        <?php else: ?>
          <a href="favorites.php" class="btn-outline-gold" style="color: var(--gold-light); border-color: var(--gold);">
            My Favorites
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <!-- ── End CTA ───────────────────────────────────────────── -->

</main>

<?php require_once 'includes/footer.php'; ?>
