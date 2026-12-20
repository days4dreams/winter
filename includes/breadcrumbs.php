<?php
/**
 * Structured data for Google: the breadcrumb trail (Home > The Guide > post),
 * so search results can show where a page sits on the site.
 * A page sets $breadcrumbs before including head.php, e.g.
 *   $breadcrumbs = ['/' => 'Home', '/the-guide' => 'The Guide', '/the-guide/my-post' => 'My post'];
 */
$items = [];
$position = 1;
foreach ($breadcrumbs as $path => $name) {
    $items[] = [
        '@type' => 'ListItem',
        'position' => $position++,
        'name' => $name,
        'item' => $site['url'] . $path,
    ];
}
$data = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
?>
  <script type="application/ld+json"><?= json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG) ?></script>
