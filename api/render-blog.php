<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');

$site = rtrim((string) ($CONFIG['site_url'] ?? 'https://fixoonova.ae'), '/');
$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';

function blog_escape(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function blog_template(): string
{
  $root = dirname(__DIR__);
  foreach ([$root . '/blog/index.html', $root . '/index.html'] as $path) {
    if (is_file($path)) {
      $html = file_get_contents($path);
      if (is_string($html) && $html !== '') {
        return $html;
      }
    }
  }
  return '<!doctype html><html lang="en"><head><meta charset="UTF-8"><title>Fixoo Nova</title></head><body><div id="root"><!--SSR_START--><!--SSR_END--></div></body></html>';
}

function blog_replace_meta(string $html, string $attr, string $key, string $content): string
{
  $pattern = '/<meta\b[^>]*\b' . $attr . '="' . preg_quote($key, '/') . '"[^>]*>/i';
  if (!preg_match($pattern, $html)) {
    return $html;
  }
  return preg_replace_callback(
    $pattern,
    static function (array $match) use ($content): string {
      $tag = $match[0];
      $escaped = blog_escape($content);
      if (preg_match('/\bcontent="/i', $tag)) {
        return preg_replace('/\bcontent="[\s\S]*?"/i', 'content="' . $escaped . '"', $tag, 1) ?? $tag;
      }
      return preg_replace('/\s*\/?>$/', ' content="' . $escaped . '" />', $tag, 1) ?? $tag;
    },
    $html,
    1,
  ) ?? $html;
}

function blog_apply_seo(string $html, string $title, string $description, string $url, string $image, string $ogType, string $crawler): string
{
  $html = preg_replace('/<title>[\s\S]*?<\/title>/i', '<title>' . blog_escape($title) . '</title>', $html, 1) ?? $html;
  $html = blog_replace_meta($html, 'name', 'description', $description);
  $html = blog_replace_meta($html, 'name', 'robots', 'index, follow');
  $html = preg_replace('/<link rel="canonical" href="[^"]*"\s*\/>/i', '<link rel="canonical" href="' . blog_escape($url) . '" />', $html, 1) ?? $html;
  $html = blog_replace_meta($html, 'property', 'og:url', $url);
  $html = blog_replace_meta($html, 'property', 'og:title', $title);
  $html = blog_replace_meta($html, 'property', 'og:description', $description);
  $html = blog_replace_meta($html, 'property', 'og:image', $image);
  $html = blog_replace_meta($html, 'property', 'og:type', $ogType);
  $html = blog_replace_meta($html, 'name', 'twitter:title', $title);
  $html = blog_replace_meta($html, 'name', 'twitter:description', $description);
  $html = blog_replace_meta($html, 'name', 'twitter:image', $image);
  $block = "<!--SSR_START-->\n      <div class=\"seo-crawler\" aria-hidden=\"true\">\n" . $crawler . "\n      </div>\n      <!--SSR_END-->";
  if (str_contains($html, '<!--SSR_START-->')) {
    $html = preg_replace('/<!--SSR_START-->[\s\S]*?<!--SSR_END-->/', $block, $html, 1) ?? $html;
  }
  return $html;
}

function blog_safe_content(string $html): string
{
  $html = preg_replace('#<(script|iframe|object|embed|form)[\s\S]*?</\1>#i', '', $html) ?? $html;
  $html = preg_replace('#<(script|iframe|object|embed|form)\b[^>]*>#i', '', $html) ?? $html;
  $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
  $html = preg_replace('/\s(href|src|xlink:href)\s*=\s*([\'"])\s*javascript:[^\'"]*\2/i', '', $html) ?? $html;
  return $html;
}

$defaultImage = 'https://res.cloudinary.com/dg7r4k0up/image/upload/q_auto,f_auto,w_1200,h_630,c_fill/v1780903670/hero-banner-1_xdunup.jpg';

try {
  if ($slug !== '') {
    $stmt = db()->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    if (!$row) {
      http_response_code(404);
      $html = blog_template();
      echo blog_apply_seo(
        $html,
        'Page Not Found | Fixoo Nova',
        'The page you are looking for does not exist or has been moved.',
        $site . '/blog/' . rawurlencode($slug),
        $defaultImage,
        'website',
        '<main><h1>Page not found</h1><p>This blog post does not exist.</p><p><a href="/blog">Back to blog</a></p></main>',
      );
      exit;
    }

    $post = map_post($row, true);
    $title = trim((string) ($post['metaTitle'] ?: $post['title'] . ' | Fixoo Nova'));
    $description = trim((string) ($post['metaDescription'] ?: $post['excerpt'] ?: $post['title']));
    $url = $site . '/blog/' . rawurlencode((string) $post['slug']);
    $image = $post['coverImage'] ?: $defaultImage;
    $cover = $post['coverImage']
      ? '<img src="' . blog_escape((string) $post['coverImage']) . '" alt="' . blog_escape((string) $post['title']) . ' cover image" width="1200" height="630" />'
      : '';
    $crawler = '<main><article>'
      . '<p><a href="/blog">Blog</a></p>'
      . '<h1>' . blog_escape((string) $post['title']) . '</h1>'
      . ($post['excerpt'] ? '<p>' . blog_escape((string) $post['excerpt']) . '</p>' : '')
      . $cover
      . '<div>' . blog_safe_content((string) ($post['content'] ?? '')) . '</div>'
      . '</article>'
      . '<nav aria-label="Primary"><a href="/">Home</a> <a href="/services">Services</a> <a href="/blog">Blog</a> <a href="/contact">Contact</a></nav>'
      . '</main>';

    echo blog_apply_seo(blog_template(), $title, $description, $url, $image, 'article', $crawler);
    exit;
  }

  $stmt = db()->query(
    "SELECT slug, title, excerpt FROM blog_posts WHERE status = 'published' ORDER BY COALESCE(published_at, created_at) DESC"
  );
  $items = '';
  foreach ($stmt->fetchAll() as $row) {
    $postSlug = trim((string) ($row['slug'] ?? ''));
    if ($postSlug === '') continue;
    $items .= '<li><a href="/blog/' . blog_escape($postSlug) . '">' . blog_escape((string) $row['title']) . '</a>';
    if (!empty($row['excerpt'])) {
      $items .= '<p>' . blog_escape((string) $row['excerpt']) . '</p>';
    }
    $items .= '</li>';
  }

  $crawler = '<main><section><h1>Fixoo Nova Blog</h1>'
    . '<p>Practical guides on building maintenance, AC care, plumbing and property upkeep across Dubai and Dubai South.</p>'
    . '<ul>' . $items . '</ul></section>'
    . '<nav aria-label="Primary"><a href="/">Home</a> <a href="/about">About</a> <a href="/services">Services</a> <a href="/blog">Blog</a> <a href="/contact">Contact</a></nav>'
    . '</main>';

  echo blog_apply_seo(
    blog_template(),
    'Building Maintenance Blog Dubai | Fixoo Nova',
    'Tips and guides from Fixoo Nova on AC, plumbing, electrical and property maintenance for homes and businesses in Dubai.',
    $site . '/blog',
    $defaultImage,
    'website',
    $crawler,
  );
} catch (Throwable $e) {
  http_response_code(500);
  echo blog_template();
}
exit;
