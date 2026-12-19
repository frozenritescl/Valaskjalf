<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Shrinks uploaded images to a bounding box and re-encodes them as WebP with plain GD
 * (no extra package, works on shared hosting). Anything it cannot handle is left as is.
 */
final class ImageOptimizer
{
    public const QUALITY = 82;

    /** Bounding boxes per use, in pixels: [max width, max height]. */
    public const SIZES = [
        'cover' => [1440, 1800],   // ritual images, concert posters
        'post' => [1400, 1400],    // wall posts
        'logo' => [600, 600],      // shop logos and band logos
    ];

    /** Re-encode raw image bytes. Returns WebP bytes, or null when the input should be kept untouched. */
    public static function toWebp(string $bytes, string $size): ?string
    {
        [$maxW, $maxH] = self::SIZES[$size];

        if (! function_exists('imagewebp') || self::isAnimatedGif($bytes)) {
            return null;
        }

        $previousLimit = ini_get('memory_limit');
        @ini_set('memory_limit', '512M');

        try {
            $source = @imagecreatefromstring($bytes);

            if (! $source instanceof GdImage) {
                return null;
            }

            $source = self::applyExifOrientation($source, $bytes);
            $width = imagesx($source);
            $height = imagesy($source);
            $scale = min(1, $maxW / $width, $maxH / $height);
            $targetW = max(1, (int) round($width * $scale));
            $targetH = max(1, (int) round($height * $scale));

            $target = imagecreatetruecolor($targetW, $targetH);
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
            imagecopyresampled($target, $source, 0, 0, 0, 0, $targetW, $targetH, $width, $height);

            ob_start();
            imagewebp($target, null, self::QUALITY);
            $webp = (string) ob_get_clean();

            imagedestroy($source);
            imagedestroy($target);

            // Never make a file bigger than what was uploaded (e.g. an already tiny PNG).
            return $webp !== '' && strlen($webp) < strlen($bytes) ? $webp : null;
        } catch (Throwable $e) {
            Log::warning('Image optimization failed: '.$e->getMessage());

            return null;
        } finally {
            @ini_set('memory_limit', (string) $previousLimit);
        }
    }

    /** Store an upload optimized in $directory on $disk; null when it could not be optimized. */
    public static function store(string $bytes, string $disk, string $directory, string $size): ?string
    {
        $webp = self::toWebp($bytes, $size);

        if ($webp === null) {
            return null;
        }

        $path = trim($directory, '/').'/'.Str::ulid()->toBase32().'.webp';
        Storage::disk($disk)->put($path, $webp, 'public');

        return $path;
    }

    private static function isAnimatedGif(string $bytes): bool
    {
        return str_starts_with($bytes, 'GIF') && substr_count($bytes, "\x00\x21\xF9\x04") > 1;
    }

    /** Phone photos are often stored sideways with an EXIF flag; GD ignores it, so rotate here. */
    private static function applyExifOrientation(GdImage $image, string $bytes): GdImage
    {
        if (! function_exists('exif_read_data') || ! str_starts_with($bytes, "\xFF\xD8")) {
            return $image;
        }

        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($bytes));
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        if ($rotated instanceof GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }
}
