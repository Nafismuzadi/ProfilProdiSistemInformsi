<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Foto dosen wajib PNG dengan area transparan nyata.
 * ponytail: cek alpha sampling 1/16 piksel — cukup untuk menolak PNG opaque,
 * naikkan presisi kalau ada false-positive.
 */
class TransparentPng implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $path = $value instanceof UploadedFile ? $value->getRealPath() : null;

        if (! $path || ! is_file($path)) {
            return; // biarkan rule lain yang menangani file hilang
        }

        $info = @getimagesize($path);

        if (! $info || $info[2] !== IMAGETYPE_PNG) {
            $fail('Foto harus berupa file PNG.');

            return;
        }

        if ($info[0] < 300 || $info[1] < 400) {
            $fail('Ukuran foto minimal 300x400 piksel.');
        }

        if (! function_exists('imagecreatefrompng')) {
            return; // GD tanpa PNG support: jangan blokir admin
        }

        $image = @imagecreatefrompng($path);

        if (! $image) {
            $fail('File PNG tidak dapat dibaca.');

            return;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $transparent = false;

        for ($y = 0; $y < $height && ! $transparent; $y += 16) {
            for ($x = 0; $x < $width; $x += 16) {
                $alpha = (imagecolorat($image, $x, $y) >> 24) & 0x7F;

                if ($alpha > 0) {
                    $transparent = true;
                    break;
                }
            }
        }

        imagedestroy($image);

        if (! $transparent) {
            $fail('PNG tidak punya background transparan. Hapus background fotonya dulu.');
        }
    }
}
