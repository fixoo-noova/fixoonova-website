<?php
declare(strict_types=1);

require_once __DIR__ . '/uploads.php';

$filename = safe_upload_filename((string) ($_GET['f'] ?? ''));
if ($filename === null) {
  http_response_code(400);
  exit('Invalid file');
}

$dirs = [];
$persistent = persistent_uploads_dir();
if ($persistent) {
  $dirs[] = $persistent;
}
$dirs[] = public_uploads_dir();

$path = null;
foreach ($dirs as $dir) {
  $candidate = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
  if (is_file($candidate)) {
    $path = $candidate;
    break;
  }
}

if ($path === null) {
  http_response_code(404);
  exit('Not found');
}

$mime = 'application/octet-stream';
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$types = [
  'jpg' => 'image/jpeg',
  'jpeg' => 'image/jpeg',
  'png' => 'image/png',
  'webp' => 'image/webp',
  'gif' => 'image/gif',
];
if (isset($types[$ext])) {
  $mime = $types[$ext];
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . (string) filesize($path));
header('Cache-Control: public, max-age=31536000, immutable');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
