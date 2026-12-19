<?php
declare(strict_types=1);

function public_uploads_dir(): string
{
  return dirname(__DIR__) . '/uploads';
}

function persistent_private_dir(): ?string
{
  $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
  if ($docRoot && basename($docRoot) === 'public_html') {
    return dirname($docRoot) . '/fixoo-private';
  }

  // Hostinger layout: this file lives in public_html/api.
  $apiDir = realpath(__DIR__);
  if ($apiDir && basename(dirname($apiDir)) === 'public_html') {
    return dirname(dirname($apiDir)) . '/fixoo-private';
  }

  return null;
}

function persistent_uploads_dir(): ?string
{
  $private = persistent_private_dir();
  return $private ? $private . '/uploads' : null;
}

function persistent_config_path(): ?string
{
  $private = persistent_private_dir();
  return $private ? $private . '/config.php' : null;
}

function ensure_dir(string $dir): bool
{
  if (is_dir($dir)) {
    return true;
  }
  return mkdir($dir, 0755, true) || is_dir($dir);
}

function migrate_legacy_uploads(string $from, string $to): void
{
  if (!is_dir($from) || !ensure_dir($to)) {
    return;
  }

  $fromReal = realpath($from);
  $toReal = realpath($to);
  if (!$fromReal || !$toReal || $fromReal === $toReal) {
    return;
  }

  foreach (scandir($fromReal) ?: [] as $name) {
    if ($name === '.' || $name === '..' || $name === '.htaccess' || $name === '.gitkeep') {
      continue;
    }
    if (!preg_match('/^[A-Za-z0-9._-]+$/', $name)) {
      continue;
    }
    $source = $fromReal . DIRECTORY_SEPARATOR . $name;
    $dest = $toReal . DIRECTORY_SEPARATOR . $name;
    if (is_file($source) && !is_file($dest)) {
      @copy($source, $dest);
    }
  }
}

function resolve_uploads_path(array $config): string
{
  $persistent = persistent_uploads_dir();
  if ($persistent !== null && ensure_dir($persistent)) {
    migrate_legacy_uploads(public_uploads_dir(), $persistent);
    return $persistent;
  }

  $configured = (string) ($config['uploads_path'] ?? public_uploads_dir());
  ensure_dir($configured);
  return $configured;
}

function safe_upload_filename(string $name): ?string
{
  $base = basename($name);
  if ($base === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $base)) {
    return null;
  }
  return $base;
}
