<?php
// sitemap.xml (served through .htaccess): the page in French and English, with hreflang alternates
header('Content-Type: application/xml; charset=utf-8');
$host = preg_replace('/[^a-z0-9.:-]/i', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$base = 'https://' . $host . '/';
$urls = array($base . '?lang=FR', $base . '?lang=EN');
$modified = date('Y-m-d', filemtime(__DIR__ . '/index.php'));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach ($urls as $url) {
    echo "  <url>\n    <loc>" . htmlspecialchars($url) . "</loc>\n    <lastmod>$modified</lastmod>\n";
    echo '    <xhtml:link rel="alternate" hreflang="fr" href="' . htmlspecialchars($urls[0]) . "\"/>\n";
    echo '    <xhtml:link rel="alternate" hreflang="en" href="' . htmlspecialchars($urls[1]) . "\"/>\n";
    echo '    <xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($base) . "\"/>\n  </url>\n";
}
echo "</urlset>\n";
