<?php
declare(strict_types=1);
$documentRoot = dirname(__DIR__, 2);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$targetPath = $documentRoot . $requestPath;
if ($requestPath !== '/' && is_file($targetPath)) {
    return false;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $documentRoot . '/index.php';
