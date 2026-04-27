<?php
// includes/openlibrary.php — Open Library API integration for book covers

/**
 * Check if external API calls are allowed
 * (Some free hosting providers block external requests)
 */
function isApiEnabled(): bool {
    static $enabled = null;
    
    if ($enabled === null) {
        // Check if allow_url_fopen is enabled
        $enabled = ini_get('allow_url_fopen') == 1;
        
        // Also check if we're on a restricted host
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if (strpos($host, 'infinityfree') !== false || 
            strpos($host, '000webhost') !== false ||
            strpos($host, 'freehosting') !== false) {
            // Free hosts often block external requests
            $enabled = false;
        }
    }
    
    return $enabled;
}

/**
 * Get book cover URL from Open Library API
 * 
 * @param string $title Book title
 * @param string $author Book author
 * @return string|null Cover URL or null if not found
 */
function getOpenLibraryCover(string $title, string $author): ?string {
    // Skip API call if not enabled
    if (!isApiEnabled()) {
        return null;
    }
    
    static $cache = [];
    
    $cacheKey = md5($title . $author);
    if (isset($cache[$cacheKey])) {
        return $cache[$cacheKey];
    }
    
    // Try to use cURL if available (more reliable on shared hosting)
    if (function_exists('curl_init')) {
        return getOpenLibraryCoverCurl($title, $author, $cache, $cacheKey);
    }
    
    // Fallback to file_get_contents
    $query = urlencode($title . ' ' . $author);
    $apiUrl = "https://openlibrary.org/search.json?q={$query}&limit=1&fields=cover_i,isbn";
    
    $context = stream_context_create([
        'http' => [
            'timeout' => 2,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            'ignore_errors' => true
        ]
    ]);
    
    $response = @file_get_contents($apiUrl, false, $context);
    if ($response === false) {
        $cache[$cacheKey] = null;
        return null;
    }
    
    $data = json_decode($response, true);
    if (!isset($data['docs'][0]['cover_i'])) {
        $cache[$cacheKey] = null;
        return null;
    }
    
    $coverId = $data['docs'][0]['cover_i'];
    $coverUrl = "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg";
    
    $cache[$cacheKey] = $coverUrl;
    return $coverUrl;
}

/**
 * Get cover using cURL (more reliable on shared hosting)
 */
function getOpenLibraryCoverCurl(string $title, string $author, array &$cache, string $cacheKey): ?string {
    $query = urlencode($title . ' ' . $author);
    $apiUrl = "https://openlibrary.org/search.json?q={$query}&limit=1&fields=cover_i,isbn";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 2,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_SSL_VERIFYPEER => false // For shared hosting SSL issues
    ]);
    
    $response = @curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response === false || $httpCode !== 200) {
        $cache[$cacheKey] = null;
        return null;
    }
    
    $data = json_decode($response, true);
    if (!isset($data['docs'][0]['cover_i'])) {
        $cache[$cacheKey] = null;
        return null;
    }
    
    $coverId = $data['docs'][0]['cover_i'];
    $coverUrl = "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg";
    
    $cache[$cacheKey] = $coverUrl;
    return $coverUrl;
}

/**
 * Get book cover URL with fallback
 * 
 * @param array $book Book data array
 * @return string Cover URL (Open Library or default)
 */
function getBookCoverUrl(array $book): string {
    // Check if local cover exists
    if (!empty($book['cover_image_path']) && file_exists($book['cover_image_path'])) {
        return htmlspecialchars($book['cover_image_path'], ENT_QUOTES, 'UTF-8');
    }
    
    // Try Open Library API (only if enabled)
    if (isApiEnabled()) {
        $openLibraryCover = @getOpenLibraryCover($book['title'], $book['author']);
        if ($openLibraryCover) {
            return htmlspecialchars($openLibraryCover, ENT_QUOTES, 'UTF-8');
        }
    }
    
    // Fallback to default (will show SVG icon)
    return 'assets/images/default_cover.jpg';
}

/**
 * Check if book has a valid cover (local or API)
 * 
 * @param array $book Book data array
 * @return bool
 */
function hasBookCover(array $book): bool {
    if (!empty($book['cover_image_path']) && file_exists($book['cover_image_path'])) {
        return true;
    }
    
    $openLibraryCover = getOpenLibraryCover($book['title'], $book['author']);
    return $openLibraryCover !== null;
}
