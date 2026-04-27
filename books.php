<?php
// books.php — Browse and search all books

$pageTitle = 'Browse Books';
require_once 'includes/functions.php';
startSession();

$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');
$language = trim($_GET['language'] ?? '');

// Validate category and language against allowed values
$validCategories = getCategories();
$validLanguages  = getLanguages();
if (!in_array($category, $validCategories, true)) $category = '';
if (!in_array($language, $validLanguages, true))  $language = '';

$books = getAllBooks($search, $category, $language);

require_once 'includes/header.php';
?>

<main>

  <!-- ── Page Hero ─────────────────────────────────────────── -->
  <section class="page-hero">
    <div class="container">
      <h1>Browse Books</h1>
      <p>Explore our full library — search, filter, and discover your next great read.</p>
    </div>
  </section>

  <!-- ── Search & Filter ───────────────────────────────────── -->
  <section style="background: var(--cream); padding: 2rem 0 0.5rem;">
    <div class="container">
      <?php renderFlash(); ?>
      <form method="GET" action="books.php">
        <div class="filter-bar">
          <div class="row g-3 align-items-end">

            <div class="col-md-5">
              <label style="font-size:0.85rem; font-weight:600; color:var(--text-main); margin-bottom:0.35rem; display:block;">Search</label>
              <input type="text" name="search"
                     value="<?= e($search) ?>"
                     placeholder="Title or author...">
            </div>

            <div class="col-md-3">
              <label style="font-size:0.85rem; font-weight:600; color:var(--text-main); margin-bottom:0.35rem; display:block;">Category</label>
              <select name="category">
                <option value="">All Categories</option>
                <?php foreach (getCategories() as $cat): ?>
                  <option value="<?= e($cat) ?>" <?= ($category === $cat) ? 'selected' : '' ?>>
                    <?= e($cat) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-2">
              <label style="font-size:0.85rem; font-weight:600; color:var(--text-main); margin-bottom:0.35rem; display:block;">Language</label>
              <select name="language">
                <option value="">All Languages</option>
                <?php foreach (getLanguages() as $lang): ?>
                  <option value="<?= e($lang) ?>" <?= ($language === $lang) ? 'selected' : '' ?>>
                    <?= e($lang) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
              <button type="submit" class="btn-gold" style="border-radius:10px; padding:0.55rem 1.2rem; width:100%;">
                Filter
              </button>
              <?php if ($search || $category || $language): ?>
                <a href="books.php" class="btn-outline-gold" style="border-radius:10px; padding:0.5rem 0.9rem; white-space:nowrap;">✕</a>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </form>
    </div>
  </section>

  <!-- ── Books Grid ─────────────────────────────────────────── -->
  <section class="section-gap" style="padding-top: 2rem;">
    <div class="container">

      <!-- Results count -->
      <p style="color: var(--text-muted); font-size:0.9rem; margin-bottom:1.5rem;">
        <?php
        $count = count($books);
        $parts = [];
        if ($search)   $parts[] = 'search: <strong>' . e($search) . '</strong>';
        if ($category) $parts[] = 'category: <strong>' . e($category) . '</strong>';
        if ($language) $parts[] = 'language: <strong>' . e($language) . '</strong>';
        if ($parts) {
            echo "Showing <strong>{$count}</strong> result" . ($count !== 1 ? 's' : '') . ' for ' . implode(', ', $parts);
        } else {
            echo "Showing <strong>{$count}</strong> book" . ($count !== 1 ? 's' : '') . ' in the library';
        }
        ?>
      </p>

      <?php if (empty($books)): ?>
        <div class="empty-state">
          <div class="empty-icon" style="font-size:4rem; opacity:0.4;">∅</div>
          <h4>No books found</h4>
          <p>Try adjusting your search or filters.</p>
          <a href="books.php" class="btn-gold mt-3">Clear Filters</a>
        </div>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($books as $book): ?>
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
                  <div class="book-card-footer d-flex gap-2 align-items-center flex-wrap">
                    <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn-gold" style="font-size:0.85rem; padding:0.45rem 1.1rem;">
                      View Details
                    </a>
                    <span class="badge-lang"><?= e($book['language']) ?></span>
                  </div>
                </div>

              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php require_once 'includes/footer.php'; ?>
