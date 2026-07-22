<?php
// Simple router to catch errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php-errors.log');

$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// Handle admin subdirectory routing
if (strpos($url, '/admin') === 0) {
    // For /admin/ requests, redirect through admin router
    $suburl = substr($url, 6); // Remove '/admin' prefix
    if ($suburl === '' || $suburl === '/') {
        $file = __DIR__ . '/admin/login.php';
    } else {
        $file = __DIR__ . '/admin' . $suburl;
    }
} else {
    $file = __DIR__ . $url;
    
    // If it's a directory, look for index.php
    if (is_dir($file)) {
        $file = $file . '/index.php';
    }
}

// Security check - prevent directory traversal
$realfile = realpath($file);
$realdir = realpath(__DIR__);

if ($realfile === false || strpos($realfile, $realdir) !== 0) {
    http_response_code(404);
    echo "404 Not Found";
    exit;
}

if (file_exists($realfile) && is_file($realfile)) {
    // For PHP files
    if (pathinfo($realfile, PATHINFO_EXTENSION) === 'php') {
        try {
            include $realfile;
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Error: " . $e->getMessage();
            error_log($e->getMessage());
        }
    } else {
        // For other files
        return false;
    }
} else {
    http_response_code(404);
    echo "404 Not Found: " . htmlspecialchars($url);
}
?>
