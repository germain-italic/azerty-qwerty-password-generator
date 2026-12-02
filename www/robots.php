<?php
// robots.txt (served through .htaccess): everything allowed, sitemap on the public address (siteBase)
header('Content-Type: text/plain; charset=utf-8');
include __DIR__ . '/locale.php';
echo "User-agent: *\nAllow: /\n\nSitemap: " . siteBase() . "sitemap.xml\n";
