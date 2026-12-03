<?php

namespace App\Support;

class MediaDisk
{
    public static function name(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }
}
