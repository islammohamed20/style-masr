<?php

namespace App\Services;

/**
 * Extract dominant color names from product images using GD library.
 * Uses HSV color space for accurate color identification.
 */
class ColorExtractor
{
    /**
     * Extract the dominant color name (Arabic) from an image URL or path.
     *
     * @param string $imageUrl URL or local path to the image
     * @param int $sampleSize Resize image to this dimension for faster processing
     * @return string|null Arabic color name or null if failed
     */
    public static function extractColorName(string $imageUrl, int $sampleSize = 50): ?string
    {
        $imageData = self::loadImage($imageUrl);
        if (!$imageData) {
            return null;
        }

        $width = imagesx($imageData);
        $height = imagesy($imageData);

        // Crop to center 70% to skip background (SHEIN images have white/gray backgrounds)
        $cropMarginX = (int)($width * 0.15);
        $cropMarginY = (int)($height * 0.15);
        $startX = $cropMarginX;
        $endX = $width - $cropMarginX;
        $startY = $cropMarginY;
        $endY = $height - $cropMarginY;

        $colorCounts = [];
        $totalPixels = 0;
        $stepX = max(1, (int)(($endX - $startX) / $sampleSize));
        $stepY = max(1, (int)(($endY - $startY) / $sampleSize));

        for ($x = $startX; $x < $endX; $x += $stepX) {
            for ($y = $startY; $y < $endY; $y += $stepY) {
                $rgb = imagecolorat($imageData, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                $totalPixels++;

                $qr = (int)($r / 24) * 24;
                $qg = (int)($g / 24) * 24;
                $qb = (int)($b / 24) * 24;
                $key = "{$qr},{$qg},{$qb}";
                $colorCounts[$key] = ($colorCounts[$key] ?? 0) + 1;
            }
        }

        imagedestroy($imageData);

        if (empty($colorCounts)) {
            return null;
        }

        arsort($colorCounts);
        $topColors = array_slice($colorCounts, 0, 5, true);
        $totalSamples = array_sum($topColors);

        // If the dominant color is white/black background, check if there's a significant secondary color
        $topKey = array_key_first($topColors);
        [$tr, $tg, $tb] = array_map('intval', explode(',', $topKey));
        $topBrightness = ($tr + $tg + $tb) / 3;

        if ($topBrightness > 248 || $topBrightness < 5) {
            // Background dominates — look at non-background colors
            $fgColors = [];
            foreach ($colorCounts as $key => $count) {
                [$r, $g, $b] = array_map('intval', explode(',', $key));
                $brightness = ($r + $g + $b) / 3;
                if ($brightness <= 248 && $brightness >= 5) {
                    $fgColors[$key] = $count;
                }
            }
            if (!empty($fgColors)) {
                arsort($fgColors);
                $topColors = array_slice($fgColors, 0, 5, true);
                $totalSamples = array_sum($topColors);
            }
        }

        $bestMatch = null;
        $bestScore = 0;

        foreach ($topColors as $colorKey => $count) {
            [$r, $g, $b] = array_map('intval', explode(',', $colorKey));
            $weight = $count / $totalSamples;
            $name = self::rgbToColorName($r, $g, $b);

            if ($name) {
                $score = $weight * 100;
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestMatch = $name;
                }
            }
        }

        if (!$bestMatch) {
            foreach ($topColors as $colorKey => $count) {
                [$r, $g, $b] = array_map('intval', explode(',', $colorKey));
                return self::rgbToColorName($r, $g, $b);
            }
        }

        return $bestMatch;
    }

    /**
     * Extract multiple dominant colors from an image.
     *
     * @param string $imageUrl
     * @param int $count Number of top colors to return
     * @return array Array of ['name' => 'أحمر', 'hex' => '#FF0000', 'percentage' => 45.2]
     */
    public static function extractMultipleColors(string $imageUrl, int $count = 3): array
    {
        $imageData = self::loadImage($imageUrl);
        if (!$imageData) {
            return [];
        }

        $width = imagesx($imageData);
        $height = imagesy($imageData);

        // Crop to center 70% to skip background
        $cropMarginX = (int)($width * 0.15);
        $cropMarginY = (int)($height * 0.15);
        $startX = $cropMarginX;
        $endX = $width - $cropMarginX;
        $startY = $cropMarginY;
        $endY = $height - $cropMarginY;

        $colorCounts = [];
        $stepX = max(1, (int)(($endX - $startX) / 50));
        $stepY = max(1, (int)(($endY - $startY) / 50));

        for ($x = $startX; $x < $endX; $x += $stepX) {
            for ($y = $startY; $y < $endY; $y += $stepY) {
                $rgb = imagecolorat($imageData, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                $qr = (int)($r / 24) * 24;
                $qg = (int)($g / 24) * 24;
                $qb = (int)($b / 24) * 24;
                $key = "{$qr},{$qg},{$qb}";
                $colorCounts[$key] = ($colorCounts[$key] ?? 0) + 1;
            }
        }

        imagedestroy($imageData);

        if (empty($colorCounts)) {
            return [];
        }

        arsort($colorCounts);
        $total = array_sum($colorCounts);
        $topColors = array_slice($colorCounts, 0, $count * 3, true);

        $results = [];
        $usedNames = [];

        foreach ($topColors as $colorKey => $cnt) {
            [$r, $g, $b] = array_map('intval', explode(',', $colorKey));
            $name = self::rgbToColorName($r, $g, $b);

            if (in_array($name, $usedNames)) {
                foreach ($results as &$res) {
                    if ($res['name'] === $name) {
                        $res['percentage'] += ($cnt / $total) * 100;
                        break;
                    }
                }
                unset($res);
                continue;
            }

            $usedNames[] = $name;
            $results[] = [
                'name' => $name,
                'hex' => sprintf('#%02X%02X%02X', $r, $g, $b),
                'percentage' => round(($cnt / $total) * 100, 1),
            ];

            if (count($results) >= $count) {
                break;
            }
        }

        usort($results, fn($a, $b) => $b['percentage'] <=> $a['percentage']);

        return $results;
    }

    /**
     * Convert RGB to HSV.
     * Returns [h (0-360), s (0-1), v (0-1)].
     */
    private static function rgbToHsv(int $r, int $g, int $b): array
    {
        $r = $r / 255;
        $g = $g / 255;
        $b = $b / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;

        $h = 0;
        if ($delta > 0) {
            if ($max === $r) {
                $h = 60 * fmod(($g - $b) / $delta, 6);
            } elseif ($max === $g) {
                $h = 60 * (($b - $r) / $delta + 2);
            } else {
                $h = 60 * (($r - $g) / $delta + 4);
            }
        }
        if ($h < 0) $h += 360;

        $s = $max > 0 ? $delta / $max : 0;
        $v = $max;

        return [$h, $s, $v];
    }

    /**
     * Identify color name from RGB using HSV color space.
     */
    private static function rgbToColorName(int $r, int $g, int $b): string
    {
        [$h, $s, $v] = self::rgbToHsv($r, $g, $b);

        // Achromatic (gray scale) — low saturation
        if ($s < 0.08) {
            if ($v > 0.85) return 'أبيض';
            if ($v > 0.5) return 'رمادي فاتح';
            if ($v > 0.25) return 'رمادي';
            if ($v > 0.1) return 'رمادي داكن';
            return 'أسود';
        }

        // Very dark
        if ($v < 0.15) {
            return 'أسود';
        }

        // Classify by hue
        if ($h < 15 || $h >= 345) {
            // Red family
            if ($v < 0.3) return 'أحمر داكن';
            if ($s < 0.35 && $v > 0.6) return 'وردي';
            if ($s < 0.4 && $v > 0.3 && $v <= 0.6) return 'خمري';
            // Brown: dark red with moderate saturation and value
            if ($v >= 0.3 && $v <= 0.7 && $s > 0.4 && $s < 0.85) return 'بني';
            return 'أحمر';
        }
        if ($h < 45) {
            // Orange family
            if ($v > 0.7 && $s < 0.5) return 'بيج';
            if ($v < 0.45) return 'بني';
            // Gold: orange-yellow with moderate saturation
            if ($s > 0.7 && $s < 0.9 && $v > 0.8) return 'ذهبي';
            return 'برتقالي';
        }
        if ($h < 70) {
            // Yellow family
            if ($v < 0.4) return 'زيتي';
            if ($s < 0.45) return 'ذهبي';
            return 'أصفر';
        }
        if ($h < 100) {
            if ($v < 0.4) return 'زيتي';
            return 'أخضر فاتح';
        }
        if ($h < 165) {
            if ($v > 0.7 && $s < 0.3) return 'نعناعي';
            return 'أخضر';
        }
        if ($h < 195) {
            return 'تركواز';
        }
        if ($h < 230) {
            if ($v < 0.45) return 'كحلي';
            if ($s < 0.3) return 'أزرق فاتح';
            return 'أزرق';
        }
        if ($h < 260) {
            if ($v < 0.45) return 'كحلي';
            return 'أزرق';
        }
        if ($h < 315) {
            // Purple family (includes magenta)
            if ($v > 0.7 && $s < 0.4) return 'بنفسجي فاتح';
            return 'بنفسجي';
        }
        if ($h < 335) {
            // Pink/Magenta family
            if ($v > 0.8 && $s < 0.5) return 'وردي';
            if ($s < 0.4) return 'خوخي';
            return 'وردي';
        }
        // 335-345: Pink-red
        if ($s < 0.4) return 'خوخي';
        return 'مرجاني';
    }

    /**
     * Load image from URL or local path.
     */
    private static function loadImage(string $url): ?\GdImage
    {
        if (file_exists($url)) {
            $data = file_get_contents($url);
        } else {
            $ctx = stream_context_create(['http' => ['timeout' => 10]]);
            $data = @file_get_contents($url, false, $ctx);
        }

        if (!$data) {
            return null;
        }

        $image = @imagecreatefromstring($data);
        return $image ?: null;
    }
}
