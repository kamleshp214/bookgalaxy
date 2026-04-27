<?php
// includes/footer.php — Shared site footer
?>

<!-- ── Footer ────────────────────────────────────────────── -->
<footer class="site-footer">
  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-4">
        <div class="footer-brand">BookGalaxy</div>
        <p style="font-size:0.88rem; line-height:1.7;">
          A curated digital library where every page opens a new world.
          Browse fiction, poetry, educational texts, and Hindi literature — all in one place.
        </p>
      </div>

      <div class="col-lg-2 col-6">
        <h6 style="color:rgba(253,248,239,0.85); font-family:'Playfair Display',serif; margin-bottom:1rem;">Navigate</h6>
        <ul class="footer-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="books.php">Browse Books</a></li>
          <li><a href="about.php">About</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-6">
        <h6 style="color:rgba(253,248,239,0.85); font-family:'Playfair Display',serif; margin-bottom:1rem;">Account</h6>
        <ul class="footer-links">
          <?php if (isLoggedIn()): ?>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="favorites.php">My Favorites</a></li>
            <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-lg-4">
        <h6 style="color:rgba(253,248,239,0.85); font-family:'Playfair Display',serif; margin-bottom:1rem;">Categories</h6>
        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
          <?php foreach (getCategories() as $cat): ?>
            <a href="books.php?category=<?= urlencode($cat) ?>" class="tag-pill" style="color:rgba(201,168,76,0.85);">
              <?= e($cat) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      &copy; <?= date('Y') ?> Book Galaxy. Crafted with passion and PHP.
    </div>
  </div>
</footer>
<!-- ── End Footer ────────────────────────────────────────── -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Book Galaxy JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
