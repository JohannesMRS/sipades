<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Smaller WebP copies of uploaded photos, made on first request and kept on the public disk in "kecil/{width}".
 */
class PhotoSizes
{
    /** @var list<int> */
    public const array WIDTHS = [400, 800, 1200, 1600];

    /** One folder and a file name, as saved by the admin forms. */
    public const string PATH = '[\w-]+/[\w-]+\.(?:jpe?g|png|webp)';

    private const int MAX_PIXELS = 25_000_000;

    /** The srcset of an uploaded photo, or null for a photo that has no smaller copies. */
    public static function srcset(?string $url): ?string
    {
        $path = Str::after((string) $url, '/storage/');

        if (! Str::startsWith((string) $url, '/storage/') || ! preg_match('#^'.self::PATH.'$#i', $path)) {
            return null;
        }

        return collect(self::WIDTHS)
            ->map(fn (int $width): string => route('foto', ['width' => $width, 'path' => $path.'.webp'], false).' '.$width.'w')
            ->implode(', ');
    }

    /** Make the copy and return its path on the public disk, or null when the photo cannot be read. */
    public static function make(string $path, int $width): ?string
    {
        $disk = Storage::disk('public');
        $copy = "kecil/{$width}/{$path}.webp";

        if ($disk->exists($copy)) {
            return $copy;
        }

        $photo = self::read($disk->path($path));

        if ($photo === null) {
            return null;
        }

        if (imagesx($photo) > $width) {
            $photo = imagescale($photo, $width, -1, IMG_BICUBIC) ?: $photo;
        }

        imagepalettetotruecolor($photo);
        imagesavealpha($photo, true);
        ob_start();
        $written = imagewebp($photo, null, 76);
        $contents = (string) ob_get_clean();

        if (! $written || $contents === '') {
            return null;
        }

        // Dipindahkan setelah selesai ditulis agar pengunjung lain tidak menerima file setengah jadi
        $draft = $copy.'.'.Str::random(8).'.tmp';
        $disk->put($draft, $contents);
        $disk->move($draft, $copy);

        return $copy;
    }

    private static function read(string $file): ?GdImage
    {
        $size = @getimagesize($file);

        if ($size === false || ! function_exists('imagewebp') || $size[0] * $size[1] > self::MAX_PIXELS) {
            return null;
        }

        $photo = @imagecreatefromstring((string) file_get_contents($file));

        if ($photo === false) {
            return null;
        }

        $orientation = $size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')
            ? (@exif_read_data($file)['Orientation'] ?? 1)
            : 1;
        $angle = [3 => 180, 6 => 270, 8 => 90][$orientation] ?? 0;

        return $angle === 0 ? $photo : (imagerotate($photo, $angle, 0) ?: $photo);
    }
}
