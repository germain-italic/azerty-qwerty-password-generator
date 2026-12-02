<?php
// sitemap.xml (served through .htaccess): one URL per language folder, with hreflang alternates
include __DIR__ . '/locale.php';
header('Content-Type: application/xml; charset=utf-8');
$host = preg_replace('/[^a-z0-9.:-]/i', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$base = 'https://' . $host . '/';
$modified = date('Y-m-d', max(filemtime(__DIR__ . '/index.php'), filemtime(__DIR__ . '/locales')));
$alternates = '';
foreach ($languages as $code => $language) {
    $alternates .= '    <xhtml:link rel="alternate" hreflang="' . $code . '" href="' . htmlspecialchars($base . $code . '/') . "\"/>\n";
}
$alternates .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($base) . "\"/>\n";
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($languages as $code => $language) {
    echo "  <url>\n    <loc>" . htmlspecialchars($base . $code . '/') . "</loc>\n    <lastmod>$modified</lastmod>\n" . $alternates . "  </url>\n";
}
echo "</urlset>\n";
