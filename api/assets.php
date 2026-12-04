<?php

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (! in_array($method, ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}

$assetPath = $_GET['path'] ?? null;

if (! is_string($assetPath) || $assetPath === '' || str_contains($assetPath, "\0") || str_contains($assetPath, '\\')) {
    http_response_code(404);
    exit;
}

$isAllowedPath = preg_match('#^(?:build|images|lottie|css|js|fonts)/.+$#D', $assetPath) === 1
    || in_array($assetPath, ['favicon.ico', 'robots.txt'], true);

if (! $isAllowedPath || preg_match('#(?:^|/)\.{1,2}(?:/|$)#', $assetPath) === 1) {
    http_response_code(404);
    exit;
}

$publicRoot = realpath(__DIR__.'/../public');
$assetFile = $publicRoot === false
    ? false
    : realpath($publicRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $assetPath));

if (
    $publicRoot === false
    || $assetFile === false
    || ! str_starts_with($assetFile, $publicRoot.DIRECTORY_SEPARATOR)
    || ! is_file($assetFile)
) {
    http_response_code(404);
    exit;
}

$mimeTypes = [
    'avif' => 'image/avif',
    'css' => 'text/css; charset=utf-8',
    'gif' => 'image/gif',
    'ico' => 'image/x-icon',
    'jpeg' => 'image/jpeg',
    'jpg' => 'image/jpeg',
    'js' => 'application/javascript; charset=utf-8',
    'json' => 'application/json; charset=utf-8',
    'map' => 'application/json; charset=utf-8',
    'otf' => 'font/otf',
    'png' => 'image/png',
    'svg' => 'image/svg+xml',
    'ttf' => 'font/ttf',
    'txt' => 'text/plain; charset=utf-8',
    'webp' => 'image/webp',
    'wasm' => 'application/wasm',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
];

$extension = strtolower(pathinfo($assetFile, PATHINFO_EXTENSION));

if (! isset($mimeTypes[$extension])) {
    http_response_code(404);
    exit;
}

header('Content-Type: '.$mimeTypes[$extension]);
header(str_starts_with($assetPath, 'build/') ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=3600');
header('Content-Length: '.filesize($assetFile));

if ($method === 'GET') {
    readfile($assetFile);
}
