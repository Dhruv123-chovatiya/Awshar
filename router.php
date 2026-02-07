<?php
// Simple router for PHP built-in server: /about -> about.php, /contact -> contact.php, etc.
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri !== '/' && $uri !== '/index.php' && file_exists(__DIR__ . $uri . '.php')) {
    $_SERVER['SCRIPT_NAME'] = $uri . '.php';
    include __DIR__ . $uri . '.php';
    return true;
}
if ($uri === '/' && file_exists(__DIR__ . '/index.php')) {
    include __DIR__ . '/index.php';
    return true;
}
return false;
