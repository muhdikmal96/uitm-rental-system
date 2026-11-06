<?php

namespace App\Services;

class ImageService
{
    /**
     * Automatically detect and crop QR code region from vertical screenshot images.
     *
     * @param string $absolutePath
     * @return bool
     */
    public static function autoCropQrCode(string $absolutePath): bool
    {
        if (!file_exists($absolutePath) || !extension_loaded('gd')) {
            return false;
        }

        $info = @getimagesize($absolutePath);
        if (!$info) {
            return false;
        }

        $width = $info[0];
        $height = $info[1];
        $mime = $info['mime'];

        // If the image is already square or landscape (aspect ratio <= 1.15), keep original
        $aspect = $height / $width;
        if ($aspect <= 1.15) {
            return false;
        }

        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $src = @imagecreatefromjpeg($absolutePath);
                break;
            case 'image/png':
                $src = @imagecreatefrompng($absolutePath);
                break;
            case 'image/webp':
                $src = @imagecreatefromwebp($absolutePath);
                break;
            default:
                return false;
        }

        if (!$src) {
            return false;
        }

        // Scan scanlines between 15% and 85% of image height
        $startY = (int) ($height * 0.15);
        $endY = (int) ($height * 0.85);
        $stepY = max(3, (int) ($height / 350));
        $stepX = max(2, (int) ($width / 250));

        $consecutiveBlocks = [];
        $currentBlock = [];

        for ($y = $startY; $y < $endY; $y += $stepY) {
            $transitions = 0;
            $prev = null;
            for ($x = (int) ($width * 0.08); $x < (int) ($width * 0.92); $x += $stepX) {
                $rgb = imagecolorat($src, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $lum = 0.299 * $r + 0.587 * $g + 0.114 * $b;
                $isDark = ($lum < 170);
                if ($prev !== null && $isDark !== $prev) {
                    $transitions++;
                }
                $prev = $isDark;
            }

            // QR codes have 20+ light/dark frequency transitions across a row
            if ($transitions >= 18) {
                $currentBlock[] = $y;
            } else {
                if (count($currentBlock) > 8) {
                    $consecutiveBlocks[] = $currentBlock;
                }
                $currentBlock = [];
            }
        }
        if (count($currentBlock) > 8) {
            $consecutiveBlocks[] = $currentBlock;
        }

        // Pick the largest dense block (the actual QR code matrix)
        $largestBlock = null;
        $maxBlockHeight = 0;
        foreach ($consecutiveBlocks as $block) {
            $bH = max($block) - min($block);
            if ($bH > $maxBlockHeight) {
                $maxBlockHeight = $bH;
                $largestBlock = $block;
            }
        }

        if ($largestBlock && $maxBlockHeight > 50) {
            $minY = min($largestBlock);
            $maxY = max($largestBlock);

            // Find horizontal bounds within that QR Y region
            $colTransitions = [];
            for ($x = 0; $x < $width; $x += $stepX) {
                $transitions = 0;
                $prev = null;
                for ($y = $minY; $y <= $maxY; $y += $stepY) {
                    $rgb = imagecolorat($src, $x, $y);
                    $lum = 0.299 * (($rgb >> 16) & 0xFF) + 0.587 * (($rgb >> 8) & 0xFF) + 0.114 * ($rgb & 0xFF);
                    $isDark = ($lum < 170);
                    if ($prev !== null && $isDark !== $prev) {
                        $transitions++;
                    }
                    $prev = $isDark;
                }
                if ($transitions >= 15) {
                    $colTransitions[] = $x;
                }
            }

            if (count($colTransitions) > 8) {
                $minX = min($colTransitions);
                $maxX = max($colTransitions);
            } else {
                $minX = (int) ($width * 0.15);
                $maxX = (int) ($width * 0.85);
            }

            $qrW = $maxX - $minX;
            $qrH = $maxY - $minY;
            $centerX = (int) (($minX + $maxX) / 2);
            $centerY = (int) (($minY + $maxY) / 2);

            // Crop with 25% padding around the QR code matrix (captures DuitNow / bank frame cleanly)
            $boxSize = (int) (max($qrW, $qrH) * 1.35);
            $boxSize = min($boxSize, $width, $height);

            $cropX = max(0, (int) ($centerX - ($boxSize / 2)));
            $cropY = max(0, (int) ($centerY - ($boxSize / 2)));

            if ($cropX + $boxSize > $width) {
                $cropX = $width - $boxSize;
            }
            if ($cropY + $boxSize > $height) {
                $cropY = $height - $boxSize;
            }
        } else {
            // Fallback: If no dense transitions identified, center-crop middle 55%
            $boxSize = min($width, (int) ($height * 0.5));
            $cropX = (int) (($width - $boxSize) / 2);
            $cropY = (int) (($height * 0.45) - ($boxSize / 2));
        }

        $dest = imagecreatetruecolor($boxSize, $boxSize);

        // Preserve PNG transparency if applicable
        if ($mime === 'image/png') {
            imagealphablending($dest, false);
            imagesavealpha($dest, true);
        }

        imagecopyresampled($dest, $src, 0, 0, $cropX, $cropY, $boxSize, $boxSize, $boxSize, $boxSize);

        // Save cropped result back to absolute path
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                imagejpeg($dest, $absolutePath, 92);
                break;
            case 'image/png':
                imagepng($dest, $absolutePath, 8);
                break;
            case 'image/webp':
                imagewebp($dest, $absolutePath, 90);
                break;
        }

        imagedestroy($src);
        imagedestroy($dest);

        return true;
    }
}
