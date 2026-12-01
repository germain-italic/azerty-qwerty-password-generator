<?php
// robots.txt (served through .htaccess): everything allowed, sitemap on the current host
header('Content-Type: text/plain; charset=utf-8');
$host = preg_replace('/[^a-z0-9.:-]/i', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
echo "User-agent: *\nAllow: /\n\nSitemap: https://$host/sitemap.xml\n";
