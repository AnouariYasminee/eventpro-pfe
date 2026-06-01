<?php

namespace App\Services;

use App\Models\Publication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MediaHashService
{
    public function generateHash(string $filePath): ?string
    {
        try {
            $fullPath = Storage::disk('public')->path($filePath);

            if (!file_exists($fullPath)) {
                return null;
            }

            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

            $image = match($ext) {
                'jpg', 'jpeg' => @imagecreatefromjpeg($fullPath),
                'png'         => @imagecreatefrompng($fullPath),
                'webp'        => @imagecreatefromwebp($fullPath),
                'gif'         => @imagecreatefromgif($fullPath),
                default       => null,
            };

            if (!$image) {
                return md5_file($fullPath);
            }

            $resized = imagecreatetruecolor(8, 8);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, 8, 8,
                imagesx($image), imagesy($image));

            $hash    = '';
            $pixels  = [];

            for ($y = 0; $y < 8; $y++) {
                for ($x = 0; $x < 8; $x++) {
                    $rgb       = imagecolorat($resized, $x, $y);
                    $r         = ($rgb >> 16) & 0xFF;
                    $g         = ($rgb >> 8)  & 0xFF;
                    $b         = $rgb & 0xFF;
                    $pixels[]  = intval(0.299 * $r + 0.587 * $g + 0.114 * $b);
                }
            }

            $avg = array_sum($pixels) / count($pixels);
            foreach ($pixels as $pixel) {
                $hash .= $pixel >= $avg ? '1' : '0';
            }

            imagedestroy($image);
            imagedestroy($resized);

            return $hash;

        } catch (\Exception $e) {
            Log::error('Hash generation failed: ' . $e->getMessage());
            return null;
        }
    }

    public function hammingDistance(string $hash1, string $hash2): int
    {
        if (strlen($hash1) !== strlen($hash2)) return 64;

        $distance = 0;
        for ($i = 0; $i < strlen($hash1); $i++) {
            if ($hash1[$i] !== $hash2[$i]) $distance++;
        }
        return $distance;
    }

    public function findDuplicate(string $newHash, ?int $excludeId = null): ?Publication
    {
        $publications = Publication::whereNotNull('media_hash')
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->whereIn('status', ['approved', 'pending'])
            ->select(['id', 'media_hash', 'provider_profile_id'])
            ->get();

        foreach ($publications as $pub) {
            if (strlen($newHash) === 32 && strlen($pub->media_hash) === 32) {
                if ($newHash === $pub->media_hash) return $pub;
                continue;
            }

            if (strlen($newHash) === 64 && strlen($pub->media_hash) === 64) {
                if ($this->hammingDistance($newHash, $pub->media_hash) <= 10) {
                    return $pub;
                }
            }
        }

        return null;
    }

    public function generateVideoHash(string $filePath): ?string
    {
        try {
            $fullPath = Storage::disk('public')->path($filePath);
            if (!file_exists($fullPath)) return null;
            return 'video_' . md5_file($fullPath);
        } catch (\Exception $e) {
            return null;
        }
    }
}