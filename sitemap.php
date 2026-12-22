<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');

$pages = [
    ['loc' => BCN_SITE_URL . '/', 'file' => __DIR__ . '/index.php', 'changefreq' => 'daily', 'priority' => '1.0'],
    ['loc' => BCN_SITE_URL . '/termine/', 'file' => __DIR__ . '/termine/index.php', 'changefreq' => 'daily', 'priority' => '0.9'],
    ['loc' => BCN_SITE_URL . '/tickets/', 'file' => __DIR__ . '/tickets/index.php', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => BCN_SITE_URL . '/archiv/', 'file' => __DIR__ . '/archiv/index.php', 'changefreq' => 'weekly', 'priority' => '0.6'],
    ['loc' => BCN_SITE_URL . '/backstage-muenchen-comedy/', 'file' => __DIR__ . '/backstage-muenchen-comedy/index.php', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => BCN_SITE_URL . '/gruppen-firmenevents/', 'file' => __DIR__ . '/gruppen-firmenevents/index.php', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => BCN_SITE_URL . '/comedians-firmenevents-muenchen/', 'file' => __DIR__ . '/comedians-firmenevents-muenchen/index.php', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => BCN_SITE_URL . '/galerie.html', 'file' => __DIR__ . '/galerie.php', 'changefreq' => 'monthly', 'priority' => '0.5'],
];

$dataMtime = filemtime(bcn_data_path()) ?: time();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $page) {
    $mtime = max(filemtime($page['file']) ?: 0, $dataMtime);
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($page['loc'], ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . gmdate('Y-m-d', $mtime) . "</lastmod>\n";
    echo '    <changefreq>' . $page['changefreq'] . "</changefreq>\n";
    echo '    <priority>' . $page['priority'] . "</priority>\n";
    echo "  </url>\n";
}
foreach (bcn_all_events() as $event) {
    $mtime = $dataMtime;
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($event['url'], ENT_XML1) . "</loc>\n";
    echo '    <lastmod>' . gmdate('Y-m-d', $mtime) . "</lastmod>\n";
    echo '    <changefreq>weekly</changefreq>' . "\n";
    echo '    <priority>' . (!empty($event['isPast']) ? '0.4' : '0.8') . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
