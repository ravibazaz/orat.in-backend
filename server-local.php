<?php
// Local dev router - mirrors production, where the PROJECT ROOT is the web root
// (asset URLs look like /public/assets/...).
// Usage:  php -S localhost:8000 server-local.php      or simply      php artisan serve
// (artisan serve uses ./server.php, which loads this file.)
$root = __DIR__;
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Never serve dotfiles (.env), SQL dumps or other sensitive files directly.
if (preg_match('#(^|/)\.|\.(sql|log|lock|json|md|xml)$|^/(storage|vendor|app|config|database|routes|bootstrap|tests|resources|db|new|old)/#i', $uri)) {
    http_response_code(404);
    exit('Not found');
}

// Only index.php may run; any other script (e.g. an uploaded shell) is refused.
if (preg_match('#\.ph(p\d*|tml|ar|t|ps)(\.|/|$)#i', $uri)) {
    http_response_code(404);
    exit('Not found');
}

// Optimized images (same behaviour as public/.htaccess on the live server): browsers that
// accept WebP get the resized copy from public/optimized/, created on first view if needed.
if (preg_match('#^/public/(uploads?/.+\.(?:jpe?g|png|webp))$#i', $uri, $m)
    && str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'image/webp')) {
    require_once $root . '/app/Support/ImageOptimizer.php';
    $optimizer = new \App\Support\ImageOptimizer($root);
    $relative = \App\Support\ImageOptimizer::normalize($m[1]);
    if ($relative !== null && is_file($optimizer->sourcePath($relative))) {
        if (!$optimizer->isDone($relative)) {
            $optimizer->optimize($relative);
        }
        $webp = $optimizer->webpPath($relative);
        if (is_file($webp)) {
            header('Content-Type: image/webp');
            header('Content-Length: ' . filesize($webp));
            header('Cache-Control: public, max-age=2592000');
            header('Vary: Accept');
            readfile($webp);
            return true;
        }
    }
}

// Static files are served from the project root ourselves, so this works whatever
// document root the PHP server was started with (artisan serve uses public/).
$file = realpath($root . $uri);
if ($uri !== '/' && $file !== false && is_file($file) && str_starts_with($file, realpath($root) . DIRECTORY_SEPARATOR)) {
    $types = [
        'css' => 'text/css', 'js' => 'application/javascript', 'mjs' => 'application/javascript', 'map' => 'application/json',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'webp' => 'image/webp',
        'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'ico' => 'image/x-icon', 'pdf' => 'application/pdf',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'otf' => 'font/otf', 'eot' => 'application/vnd.ms-fontobject',
        'txt' => 'text/plain', 'html' => 'text/html', 'csv' => 'text/csv', 'mp4' => 'video/mp4', 'webm' => 'video/webm',
    ];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    header('Content-Type: ' . ($types[$ext] ?? (mime_content_type($file) ?: 'application/octet-stream')));
    header('Content-Length: ' . filesize($file));
    header('Cache-Control: no-cache');
    readfile($file);
    return true;
}

require $root . '/index.php';
