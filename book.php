<?php
// book.php — Individual book detail page

require_once 'includes/functions.php';
startSession();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id < 1) {
    header('Location: books.php');
    exit;
}

$book = getBookById($id);
if (!$book) {
    http_response_code(404);
    $pageTitle = 'Book Not Found';
    require_once 'includes/header.php';
    echo '<div class="container section-gap text-center">
            <h2>Book Not Found</h2>
            <p class="text-muted">The book you are looking for does not exist.</p>
            <a href="books.php" class="btn-gold mt-3">Browse Books</a>
          </div>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle = $book['title'];

// Track recently viewed
if (isLoggedIn()) {
    if (!isset($_SESSION['recent_books'])) {
        $_SESSION['recent_books'] = [];
    }
    // Remove if already in list, then prepend
    $_SESSION['recent_books'] = array_filter(
        $_SESSION['recent_books'],
        fn($bid) => (int)$bid !== $id
    );
    array_unshift($_SESSION['recent_books'], $id);
    $_SESSION['recent_books'] = array_slice($_SESSION['recent_books'], 0, 10);
}

// ── AJAX Favorites handler ─────────────────────────────────────
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) {
    header('Content-Type: application/json');

    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'redirect' => 'login.php']);
        exit;
    }

    // Verify CSRF
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid token']);
        exit;
    }

    $action    = $_POST['action']  ?? '';
    $bookId    = (int)($_POST['book_id'] ?? 0);
    $userId    = currentUserId();

    if ($action === 'add') {
        $ok = addFavorite($userId, $bookId);
    } elseif ($action === 'remove') {
        $ok = removeFavorite($userId, $bookId);
    } else {
        $ok = false;
    }

    echo json_encode(['success' => $ok, 'action' => $action]);
    exit;
}

// ── Standard POST Favorites handler (non-AJAX fallback) ────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fav_action'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    verifyCsrf();
    $action = $_POST['fav_action'];
    $userId = currentUserId();
    if ($action === 'add') {
        addFavorite($userId, $id);
        setFlash('success', 'Added to your favorites!');
    } elseif ($action === 'remove') {
        removeFavorite($userId, $id);
        setFlash('success', 'Removed from favorites.');
    }
    header("Location: book.php?id={$id}");
    exit;
}

// Determine current favorite status
$isFav = isLoggedIn() ? isFavorite(currentUserId(), $id) : false;

require_once 'includes/header.php';
?>

<main>

  <!-- ── Page Hero ─────────────────────────────────────────── -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center" style="font-size:0.88rem;">
          <li class="breadcrumb-item"><a href="books.php" style="color:var(--gold-light);">Books</a></li>
          <li class="breadcrumb-item" style="color:rgba(253,248,239,0.6);">
            <a href="books.php?category=<?= urlencode($book['category']) ?>" style="color:var(--gold-light);">
              <?= e($book['category']) ?>
            </a>
          </li>
          <li class="breadcrumb-item active" style="color:rgba(253,248,239,0.5);" aria-current="page">
            <?= e($book['title']) ?>
          </li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- ── Book Detail ───────────────────────────────────────── -->
  <section class="section-gap">
    <div class="container">
      <?php renderFlash(); ?>

      <div class="row g-5">

        <!-- Cover Image -->
        <div class="col-md-4 col-lg-3 text-center text-md-start">
          <?php 
          $coverUrl = getBookCoverUrl($book);
          $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
          ?>
          
          <?php if ($hasCover): ?>
            <img src="<?= $coverUrl ?>"
                 alt="Cover of <?= e($book['title']) ?>"
                 class="book-detail-cover"
                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'book-detail-cover-placeholder mx-auto mx-md-0\'><svg width=\'100\' height=\'100\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'rgba(255,255,255,0.5)\' stroke-width=\'1.5\'><path d=\'M4 19.5A2.5 2.5 0 0 1 6.5 17H20\'></path><path d=\'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z\'></path></svg></div>';">
          <?php else: ?>
            <div class="book-detail-cover-placeholder mx-auto mx-md-0">
              <svg width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
              </svg>
            </div>
          <?php endif; ?>
        </div>

        <!-- Book Info -->
        <div class="col-md-8 col-lg-9">

          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge-cat"><?= e($book['category']) ?></span>
            <span class="badge-lang"><?= e($book['language']) ?></span>
          </div>

          <h1 style="font-size: clamp(1.6rem, 4vw, 2.4rem); color: var(--text-main); line-height:1.2; margin-bottom:0.5rem;">
            <?= e($book['title']) ?>
          </h1>

          <p style="font-size:1.1rem; color: var(--text-muted); font-style:italic; margin-bottom:1.5rem;">
            by <?= e($book['author']) ?>
          </p>

          <hr class="divider-gold">

          <p style="line-height:1.85; color: var(--text-main); font-size:1rem; margin: 1.5rem 0 2rem;">
            <?= nl2br(e($book['description'])) ?>
          </p>

          <!-- Action Buttons -->
          <div class="d-flex flex-wrap gap-3 align-items-center">

            <!-- Download PDF -->
            <?php if (!empty($book['pdf_file_path']) && file_exists($book['pdf_file_path'])): ?>
              <a href="<?= e($book['pdf_file_path']) ?>"
                 class="btn-gold"
                 download
                 style="display:inline-flex; align-items:center; gap:0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="7 10 12 15 17 10"></polyline>
                  <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Download PDF
              </a>
            <?php else: ?>
              <button class="btn-gold" disabled style="opacity:0.5; cursor:not-allowed;">
                PDF Not Available
              </button>
            <?php endif; ?>

            <!-- Favorites Button -->
            <?php if (isLoggedIn()): ?>
              <!-- AJAX-powered button (with form fallback) -->
              <form method="POST" action="book.php?id=<?= $id ?>" id="fav-form">
                <?= csrfField() ?>
                <input type="hidden" name="fav_action" value="<?= $isFav ? 'remove' : 'add' ?>">
                <button type="submit"
                        id="fav-toggle-btn"
                        class="<?= $isFav ? 'btn-gold' : 'btn-outline-gold' ?>"
                        data-book-id="<?= $id ?>"
                        data-action="<?= $isFav ? 'remove' : 'add' ?>"
                        data-csrf="<?= e(csrfToken()) ?>"
                        style="display:inline-flex; align-items:center; gap:0.5rem;">
                  <?php if ($isFav): ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                      <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    Remove from Favorites
                  <?php else: ?>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    Add to Favorites
                  <?php endif; ?>
                </button>
              </form>
            <?php else: ?>
              <a href="login.php" class="btn-outline-gold" style="display:inline-flex; align-items:center; gap:0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                Login to Favorite
              </a>
            <?php endif; ?>

          </div>

          <!-- Book Meta -->
          <div class="glass-card mt-4 p-3" style="display:inline-block; min-width:260px;">
            <table style="font-size:0.9rem; width:100%; border-collapse:separate; border-spacing:0 0.5rem;">
              <tr>
                <td style="color:var(--text-muted); padding-right:1.2rem; white-space:nowrap;">Category</td>
                <td><strong><?= e($book['category']) ?></strong></td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);">Language</td>
                <td><strong><?= e($book['language']) ?></strong></td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);">Added</td>
                <td><strong><?= date('d M Y', strtotime($book['created_at'])) ?></strong></td>
              </tr>
            </table>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- ── More from this Category ────────────────────────────── -->
  <?php
  $related = array_filter(
      getAllBooks('', $book['category'], ''),
      fn($b) => (int)$b['id'] !== $id
  );
  $related = array_slice($related, 0, 4);
  ?>
  <?php if (!empty($related)): ?>
    <section style="background: var(--cream); padding: 3rem 0;">
      <div class="container">
        <h2 class="section-heading">More in <?= e($book['category']) ?></h2>
        <div class="row g-4">
          <?php foreach ($related as $rb): ?>
            <div class="col-sm-6 col-md-3">
              <div class="book-card">
                <?php 
                $coverUrl = getBookCoverUrl($rb);
                $hasCover = $coverUrl !== 'assets/images/default_cover.jpg';
                ?>
                
                <?php if ($hasCover): ?>
                  <img src="<?= $coverUrl ?>"
                       alt="<?= e($rb['title']) ?>"
                       class="book-card-cover" 
                       loading="lazy"
                       onerror="this.onerror=null; this.src='assets/images/default_cover.jpg';">
                <?php else: ?>
                  <div class="book-card-cover-placeholder">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="1.5">
                      <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                      <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                  </div>
                <?php endif; ?>
                <div class="book-card-body">
                  <h3 class="book-card-title"><?= e($rb['title']) ?></h3>
                  <p class="book-card-author">by <?= e($rb['author']) ?></p>
                  <div class="book-card-footer">
                    <a href="book.php?id=<?= (int)$rb['id'] ?>" class="btn-outline-gold" style="font-size:0.85rem; padding:0.4rem 1rem;">View</a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php require_once 'includes/footer.php'; ?>
