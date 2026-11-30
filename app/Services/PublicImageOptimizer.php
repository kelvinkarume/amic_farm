<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicImageOptimizer
{
    /**
     * Store a resized WebP copy when GD supports it, otherwise keep the source.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        if (!function_exists('imagewebp') || !function_exists('imagecreatefromstring')) {
            return $file->store($directory, 'public');
        }

        $contents = $file->getContent();
        $metadata = @getimagesizefromstring($contents);

        if (!$metadata || ($metadata[0] * $metadata[1]) > 20000000) {
            return $file->store($directory, 'public');
        }

        $source = @imagecreatefromstring($contents);
        if (!$source) {
            return $file->store($directory, 'public');
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = min(1, 1600 / $sourceWidth, 1200 / $sourceHeight);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $optimized = imagecreatetruecolor($width, $height);

        imagealphablending($optimized, false);
        imagesavealpha($optimized, true);
        $transparent = imagecolorallocatealpha($optimized, 255, 255, 255, 127);
        imagefill($optimized, 0, 0, $transparent);
        imagecopyresampled($optimized, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        ob_start();
        $encoded = imagewebp($optimized, null, 82);
        $webp = ob_get_clean();

        imagedestroy($source);
        imagedestroy($optimized);

        if (!$encoded || !$webp) {
            return $file->store($directory, 'public');
        }

        $path = trim($directory, '/').'/'.Str::uuid().'.webp';
        if (!Storage::disk('public')->put($path, $webp)) {
            return $file->store($directory, 'public');
        }

        return $path;
    }
}
