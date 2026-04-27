<?php
// about.php — About page

$pageTitle = 'About';
require_once 'includes/functions.php';
startSession();

require_once 'includes/header.php';
?>

<main>

  <!-- ── Page Hero ─────────────────────────────────────────── -->
  <section class="page-hero">
    <div class="container">
      <h1>About Book Galaxy</h1>
      <p>A digital library built for curious minds and passionate readers.</p>
    </div>
  </section>

  <!-- ── About Content ─────────────────────────────────────── -->
  <section class="section-gap">
    <div class="container" style="max-width: 820px;">

      <div class="glass-card p-4 p-md-5 mb-4">
        <h2 class="section-heading">Our Story</h2>
        <p style="line-height:1.85; color:var(--text-main); font-size:1.02rem;">
          Book Galaxy was created with a single belief: that great books should be accessible to everyone.
          We are a curated digital library bringing together fiction, non-fiction, poetry, educational
          texts, and Hindi literature under one beautiful, easy-to-use roof.
        </p>
        <p style="line-height:1.85; color:var(--text-main); font-size:1.02rem; margin-top:1rem;">
          Whether you are a student looking for textbooks, a reader hunting for classic fiction,
          or a lover of Hindi literature — Book Galaxy is your destination.
        </p>
      </div>

      <div class="glass-card p-4 p-md-5 mb-4">
        <h2 class="section-heading">What We Offer</h2>
        <div class="row g-4 mt-1">
          <?php
          $features = [
              ['Library', 'Curated Library',    'Hand-picked books across five categories — Fiction, Non-Fiction, Poetry, Educational, and Hindi Literature.'],
              ['Search', 'Smart Search',       'Search books by title or author, and filter by category or language in seconds.'],
              ['Heart',  'Favorites System',   'Save books you love and access them instantly from your personal dashboard.'],
              ['Download',  'PDF Downloads',      'Download books as PDFs directly — no subscriptions, no paywalls.'],
              ['Lock', 'Secure Accounts',    'Your account is protected with industry-standard password hashing and session security.'],
              ['Globe', 'Hindi & English',    'Books in English, Hindi, and Bilingual editions — celebrating linguistic diversity.'],
          ];
          foreach ($features as [$iconName, $title, $desc]):
            $icons = [
              'Library' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
              'Search' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
              'Heart' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
              'Download' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>',
              'Lock' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
              'Globe' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
            ];
          ?>
            <div class="col-md-6">
              <div style="display:flex; gap:1rem; align-items:flex-start;">
                <span style="color:var(--gold); flex-shrink:0; line-height:1;"><?= $icons[$iconName] ?></span>
                <div>
                  <h5 style="font-family:'Playfair Display',serif; margin-bottom:0.3rem; color:var(--text-main);"><?= $title ?></h5>
                  <p style="font-size:0.9rem; color:var(--text-muted); line-height:1.6; margin:0;"><?= $desc ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="glass-card p-4 p-md-5">
        <h2 class="section-heading">Our Categories</h2>
        <div class="d-flex flex-wrap gap-2 mt-3">
          <?php foreach (getCategories() as $cat): ?>
            <a href="books.php?category=<?= urlencode($cat) ?>" class="badge-cat" style="font-size:0.92rem; padding:0.4rem 1.1rem; text-decoration:none; display:inline-block; transition:all 0.2s;">
              <?= e($cat) ?>
            </a>
          <?php endforeach; ?>
        </div>
        <p style="margin-top:1.5rem; color:var(--text-muted); font-size:0.95rem;">
          We are continuously expanding our collection. If you have suggestions, feel free to reach out.
        </p>
      </div>

    </div>
  </section>

  <!-- ── CTA ───────────────────────────────────────────────── -->
  <section style="background: linear-gradient(135deg, #1a1208 0%, #3c230a 100%); padding: 3.5rem 0; text-align:center;">
    <div class="container">
      <h2 style="color: var(--gold-light); font-size:1.9rem;">Start Reading Today</h2>
      <p style="color: rgba(253,248,239,0.75); margin: 0.8rem 0 2rem;">
        Join Book Galaxy — completely free, forever.
      </p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="books.php" class="btn-gold">Browse Library</a>
        <?php if (!isLoggedIn()): ?>
          <a href="register.php" class="btn-outline-gold" style="color: var(--gold-light); border-color: var(--gold);">
            Create Free Account
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>

</main>

<?php require_once 'includes/footer.php'; ?>
