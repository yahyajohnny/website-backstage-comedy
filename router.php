<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

$redirects = [
    '/stand-up-comedy-muenchen' => '/',
    '/stand-up-comedy-muenchen/' => '/',
    '/comedy-club-muenchen' => '/',
    '/comedy-club-muenchen/' => '/',
    '/comedy-muenchen-heute' => '/termine/',
    '/comedy-muenchen-heute/' => '/termine/',
    '/comedy-muenchen-wochenende' => '/termine/',
    '/comedy-muenchen-wochenende/' => '/termine/',
    '/index.html' => '/',
    '/shows' => '/termine/',
    '/shows/' => '/termine/',
    '/location' => '/backstage-muenchen-comedy/',
    '/location/' => '/backstage-muenchen-comedy/',
];
if (isset($redirects[$path])) {
    header('Location: ' . $redirects[$path], true, 301);
    return true;
}
if (preg_match('#^/(shows|comedians|blog)(/|$)#', $path)) {
    header('Location: ' . (str_starts_with($path, '/shows/') ? '/archiv/' : ($path === '/shows' || $path === '/shows/' ? '/termine/' : '/')), true, 301);
    return true;
}

if ($path !== '/' && is_file($file)) {
    return false;
}

if (preg_match('#^/termine/([a-z0-9-]+)/?$#', $path, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/termine/event.php';
    return true;
}

$map = [
    '/' => '/index.php',
    '/termine/' => '/termine/index.php',
    '/termine' => '/termine/index.php',
    '/tickets/' => '/tickets/index.php',
    '/tickets' => '/tickets/index.php',
    '/archiv/' => '/archiv/index.php',
    '/archiv' => '/archiv/index.php',
    '/backstage-muenchen-comedy/' => '/backstage-muenchen-comedy/index.php',
    '/gruppen-firmenevents/' => '/gruppen-firmenevents/index.php',
    '/comedians-firmenevents-muenchen/' => '/comedians-firmenevents-muenchen/index.php',
    '/galerie.html' => '/galerie.php',
    '/impressum.html' => '/impressum.php',
    '/datenschutz.html' => '/datenschutz.php',
    '/sitemap.xml' => '/sitemap.php',
    '/404.php' => '/404.php',
];

if (isset($map[$path])) {
    require __DIR__ . $map[$path];
    return true;
}

if (is_dir($file) && is_file($file . '/index.php')) {
    require $file . '/index.php';
    return true;
}

http_response_code(404);
require __DIR__ . '/404.php';
return true;
