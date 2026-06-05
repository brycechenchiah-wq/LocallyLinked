<?php
// helper functions for building urls
// took me a while to get the paths right on xampp lol

function appRoot(): string
{
    static $root = null;

    if ($root !== null) {
        return $root;
    }

    $projectRoot = realpath(__DIR__ . '/..');
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

    if ($projectRoot && $docRoot && strpos($projectRoot, $docRoot) === 0) {
        $root = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));
    } else {
        // fallback if realpath doesnt work
        $root = '/LocallyLinked2-PHP';
    }

    return rtrim($root, '/');
}

function appUrl(string $path = ''): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = appRoot();

    if ($path !== '' && $path[0] !== '/') {
        $path = '/' . $path;
    }

    return $protocol . '://' . $host . $base . $path;
}

function appEntryUrl(): string
{
    return appRoot() . '/index.php';
}

// builds links like index.php#cart so everything stays on one page
function pageUrl(string $view = 'home', array $params = []): string
{
    $base = appEntryUrl();

    if ($view === 'product' && !empty($params['id'])) {
        return $base . '#product-' . (int) $params['id'];
    }

    if ($view === 'categories' && !empty($params['category'])) {
        return $base . '#categories-' . rawurlencode($params['category']);
    }

    if ($view === 'home' || $view === '') {
        return $base;
    }

    return $base . '#' . rawurlencode($view);
}

function redirectToView(string $view = 'home', array $params = []): void
{
    header('Location: ' . pageUrl($view, $params));
    exit;
}
