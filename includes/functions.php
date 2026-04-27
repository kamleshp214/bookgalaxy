<?php
// includes/functions.php — Shared helper functions

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/openlibrary.php';

// ─── Session ────────────────────────────────────────────────────────────────

function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function currentUserId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

function currentUserName(): string {
    return htmlspecialchars($_SESSION['user_name'] ?? 'Guest', ENT_QUOTES, 'UTF-8');
}

// ─── CSRF ────────────────────────────────────────────────────────────────────

function csrfToken(): string {
    startSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function verifyCsrf(): void {
    startSession();
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid CSRF token. Please go back and try again.');
    }
}

// ─── Output Escaping ─────────────────────────────────────────────────────────

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// ─── Flash Messages ───────────────────────────────────────────────────────────

function setFlash(string $type, string $message): void {
    startSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): array {
    startSession();
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

function renderFlash(): void {
    $flash = getFlash();
    if (!empty($flash)) {
        $type  = $flash['type'] === 'error' ? 'danger' : e($flash['type']);
        $msg   = e($flash['message']);
        echo "<div class=\"alert alert-{$type} alert-dismissible fade show\" role=\"alert\">
                {$msg}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
              </div>";
    }
}

// ─── Books ────────────────────────────────────────────────────────────────────

function getAllBooks(string $search = '', string $category = '', string $language = ''): array {
    $pdo  = getPDO();
    $sql  = 'SELECT * FROM books WHERE 1=1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (title LIKE :search OR author LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }
    if ($category !== '') {
        $sql .= ' AND category = :category';
        $params[':category'] = $category;
    }
    if ($language !== '') {
        $sql .= ' AND language = :language';
        $params[':language'] = $language;
    }

    $sql .= ' ORDER BY created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getBookById(int $id): array|false {
    $pdo  = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function getPopularBooks(int $limit = 8): array {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'SELECT b.*, COUNT(f.id) AS fav_count
         FROM books b
         LEFT JOIN favorites f ON b.id = f.book_id
         GROUP BY b.id
         ORDER BY fav_count DESC, b.created_at DESC
         LIMIT :lim'
    );
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCategories(): array {
    return ['Fiction', 'Non-Fiction', 'Poetry', 'Educational / Course Related', 'Hindi Literature'];
}

function getLanguages(): array {
    return ['English', 'Hindi', 'Bilingual'];
}

// ─── Favorites ────────────────────────────────────────────────────────────────

function isFavorite(int $userId, int $bookId): bool {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'SELECT id FROM favorites WHERE user_id = :uid AND book_id = :bid LIMIT 1'
    );
    $stmt->execute([':uid' => $userId, ':bid' => $bookId]);
    return (bool)$stmt->fetch();
}

function addFavorite(int $userId, int $bookId): bool {
    if (isFavorite($userId, $bookId)) return false;
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'INSERT INTO favorites (user_id, book_id) VALUES (:uid, :bid)'
    );
    return $stmt->execute([':uid' => $userId, ':bid' => $bookId]);
}

function removeFavorite(int $userId, int $bookId): bool {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'DELETE FROM favorites WHERE user_id = :uid AND book_id = :bid'
    );
    return $stmt->execute([':uid' => $userId, ':bid' => $bookId]);
}

function getUserFavorites(int $userId): array {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'SELECT b.* FROM books b
         INNER JOIN favorites f ON b.id = f.book_id
         WHERE f.user_id = :uid
         ORDER BY f.added_at DESC'
    );
    $stmt->execute([':uid' => $userId]);
    return $stmt->fetchAll();
}

function getFavoritesCount(int $userId): int {
    $pdo  = getPDO();
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM favorites WHERE user_id = :uid'
    );
    $stmt->execute([':uid' => $userId]);
    return (int)$stmt->fetchColumn();
}

// ─── Users ────────────────────────────────────────────────────────────────────

function registerUser(string $fullName, string $email, string $password): bool {
    $pdo  = getPDO();
    $hash = password_hash($password, PASSWORD_BCRYPT);
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO users (full_name, email, password) VALUES (:name, :email, :pass)'
        );
        return $stmt->execute([':name' => $fullName, ':email' => $email, ':pass' => $hash]);
    } catch (PDOException $e) {
        return false; // Duplicate email or other DB error
    }
}

function loginUser(string $email, string $password): array|false {
    $pdo  = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

function emailExists(string $email): bool {
    $pdo  = getPDO();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    return (bool)$stmt->fetch();
}

// ─── Cover Image Helper ───────────────────────────────────────────────────────

function coverUrl(string $path): string {
    // If path exists relative to project root, use it; else use placeholder
    if (file_exists(__DIR__ . '/../' . $path)) {
        return e($path);
    }
    // Return a coloured placeholder via UI Avatars-style colour (CSS only)
    return 'assets/images/default_cover.jpg';
}
