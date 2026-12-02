<?php
// Local server reproducing www/.htaccess: php -S 127.0.0.1:8181 -t www tools/dev-router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/robots.txt') { require __DIR__ . '/../www/robots.php'; return true; }
if ($path === '/sitemap.xml') { require __DIR__ . '/../www/sitemap.php'; return true; }
if (preg_match('#^/([a-z]{2})$#', $path, $m)) { header('Location: /' . $m[1] . '/', true, 301); return true; }
if (preg_match('#^/([a-z]{2})/$#', $path, $m)) { $_GET['hl'] = $m[1]; require __DIR__ . '/../www/index.php'; return true; }
return false;
