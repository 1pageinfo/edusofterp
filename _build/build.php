<?php
/*
 * Builds the static site.  Run from the project root:
 *   C:\xampp\php\php.exe _build\build.php
 * Every file in _build/pages/ (sub-folders included) becomes the .html file at the same
 * relative path in the site root, wrapped in the shared header, footer and SEO tags.
 */
require __DIR__ . '/lib.php';

function render_page($file, $path) {
  global $C, $R;
  $R = str_repeat('../', substr_count($path, '/'));
  $m = ['path' => $path];
  $GLOBALS['ICONS'] = [];
  ob_start();
  include $file;
  $body = ob_get_clean();
  global $EXTRA_META;
  if ($EXTRA_META) { $m = array_merge($m, $EXTRA_META); $EXTRA_META = null; }
  $m['path'] = $path;
  global $SITEMAP, $SEARCH;
  if (!isset($m['raw']) && !str_contains($m['robots'] ?? '', 'noindex')) {
    $SITEMAP[] = $path;
    preg_match_all('~<h[23][^>]*>(.*?)</h[23]>~s', $body, $hh);
    $heads = implode(' · ', array_unique(array_filter(array_map(fn($x) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($x)))), $hh[1]))));
    [$cat, $ico] = match (true) {
      str_starts_with($path, 'blog_details') => ['Article', 'file-text'],
      str_starts_with($path, 'docs/') || $path === 'help-center.html' => ['Help Center', 'book'],
      (bool) preg_match('/policy|terms|cookie|disclaimer|grievance|accessib|security|shipping|refund/', $path) => ['Legal & Trust', 'shield'],
      (bool) preg_match('/school|college|university|coaching|international|groups/', $path) => ['Solution', 'school'],
      (bool) preg_match('/feature|mobile|integration|device|pricing/', $path) => ['Product', 'layers'],
      default => ['Page', 'building'],
    };
    $SEARCH[] = ['t' => preg_replace('/\s*[|–-]\s*EdusoftERP.*$/u', '', $m['title']), 'd' => $m['desc'], 'h' => mb_substr($heads, 0, 600), 'u' => $path, 'c' => $cat, 'i' => $ico];
  }
  return isset($m['raw']) ? $body : layout($m, $body);
}

$src = __DIR__ . '/pages';
$out = dirname(__DIR__);
$count = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS)) as $f) {
  if ($f->getExtension() !== 'php') continue;
  $path = str_replace('\\', '/', substr($f->getPathname(), strlen($src) + 1, -4)) . '.html';
  $html = render_page($f->getPathname(), $path);
  @mkdir(dirname("$out/$path"), 0777, true);
  file_put_contents("$out/$path", $html);
  $count++;
  echo str_pad($path, 70), number_format(strlen($html) / 1024, 1), " KB\n";
}
$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
sort($SITEMAP);
foreach ($SITEMAP as $p) {
  $pri = $p === 'index.html' ? '1.0' : (preg_match('/policy|terms|cookie|disclaimer|grievance|accessib|security|shipping|refund|sitemap/', $p) ? '0.3' : (str_starts_with($p, 'blog_details') ? '0.6' : '0.8'));
  $xml .= '  <url><loc>' . SITE . ($p === 'index.html' ? '' : $p) . '</loc><lastmod>' . date('Y-m-d') . '</lastmod><priority>' . $pri . "</priority></url>\n";
}
file_put_contents("$out/assets/search.json", json_encode($SEARCH, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
file_put_contents("$out/sitemap.xml", $xml . "</urlset>\n");
echo "Built $count pages, sitemap.xml has " . count($SITEMAP) . " URLs.\n";
