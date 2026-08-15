<?php

/**
 * Router script for PHP's built-in server (`php -S`), used only by
 * `framework/Console/Server.php`. Apache deployments get this same
 * protection from .htaccess, but the built-in server ignores .htaccess
 * entirely and would otherwise serve any file under the project root
 * (including .env) as a raw static file.
 */

$root = dirname(__DIR__);
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$deniedPrefixes = [
  '/app/',
  '/framework/',
  '/routes/',
  '/database/',
  '/config/',
  '/vendor/',
  '/scripts/',
  '/tests/',
  '/resources/views/',
  '/resources/error-templates/',
  '/resources/lang/',
];

$deniedExact = [
  '/composer.json',
  '/composer.lock',
  '/phpstan.neon',
  '/phpstan-baseline.neon',
  '/phpunit.xml',
  '/phpunit.xml.dist',
];

$basename = basename($path);
if (('' !== $basename && '.' === $basename[0]) || in_array($path, $deniedExact, true)) {
  http_response_code(403);
  exit('Forbidden');
}

foreach ($deniedPrefixes as $prefix) {
  if (0 === strpos($path, $prefix)) {
    http_response_code(403);
    exit('Forbidden');
  }
}

// Let the built-in server serve real static files directly (e.g. resources/assets/*).
$file = $root . $path;
if ('/' !== $path && is_file($file)) {
  return false;
}

require $root . '/index.php';
