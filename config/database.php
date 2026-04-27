<?php
// config/database.php — PDO connection

// Support both environment variables (Railway, Render) and direct config (InfinityFree)
define('DB_HOST', getenv('DB_HOST') ?: 'sql100.infinityfree.com');
define('DB_NAME', getenv('DB_NAME') ?: 'if0_41766531_bookgalaxy');
define('DB_USER', getenv('DB_USER') ?: 'if0_41766531');
define('DB_PASS', getenv('DB_PASS') ?: 'MWuhfXujA9ZnqUY');
define('DB_CHARSET', 'utf8mb4');

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Show a clean error — never expose raw exception in production
            die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
                    <h2>Database Connection Error</h2>
                    <p>Could not connect to the database. Please check your credentials in <code>config/database.php</code>.</p>
                    <p style="font-size:0.9rem; color:#666; margin-top:1rem;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
                 </div>');
        }
    }
    return $pdo;
}
