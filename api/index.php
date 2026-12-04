<?php

// Filesystem lambda Vercel bersifat read-only, hanya /tmp yang bisa ditulis.
// Karena itu direktori yang perlu ditulis Laravel diarahkan ke /tmp sebelum
// framework di-bootstrap.
$writable = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/livewire-tmp',
];

foreach ($writable as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

// Hanya dipakai sebagai fallback: kalau variabel yang sama sudah diisi di
// dashboard Vercel, nilai dari sana yang menang.
$defaults = [
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'LOG_CHANNEL' => 'stderr',
    'LOG_STACK' => 'stderr',
];

foreach ($defaults as $key => $value) {
    if (getenv($key) !== false && getenv($key) !== '') {
        continue;
    }

    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__.'/../public/index.php';
