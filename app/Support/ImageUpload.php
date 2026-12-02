<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class ImageUpload
{
    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'heic', 'heif'];

    public const HEIC_EXTENSIONS = ['heic', 'heif'];

    public const HEIC_MIMES = [
        'image/heic',
        'image/heif',
        'image/heic-sequence',
        'image/heif-sequence',
    ];

    /**
     * Aturan validasi upload gambar termasuk format iPhone (.heic / .heif).
     */
    public static function validationRules(int $maxKb = 12288): array
    {
        return [
            'file',
            'max:' . $maxKb,
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof UploadedFile) {
                    $fail('File gambar tidak valid.');
                    return;
                }

                $ext = strtolower($value->getClientOriginalExtension());
                $mime = strtolower((string) $value->getMimeType());

                $isAllowedExt = in_array($ext, self::ALLOWED_EXTENSIONS, true);
                $isAllowedMime = str_starts_with($mime, 'image/')
                    || in_array($mime, self::HEIC_MIMES, true)
                    || ($mime === 'application/octet-stream' && in_array($ext, self::HEIC_EXTENSIONS, true));

                if (! $isAllowedExt && ! $isAllowedMime) {
                    $fail('Format gambar harus JPG, PNG, WebP, GIF, atau HEIC/HEIF.');
                }
            },
        ];
    }

    /**
     * Simpan gambar ke disk public. Jika formatnya HEIC/HEIF, otomatis dikonversi
     * ke JPEG supaya bisa tampil normal di semua browser (Chrome, Firefox, Edge, Safari).
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        if (! self::isHeic($file)) {
            return $file->store($directory, 'public');
        }

        $converted = self::convertHeicPathToPublicJpg($file->getRealPath(), $directory);
        if ($converted !== null) {
            return $converted;
        }

        // Fallback terakhir jika server tidak punya konverter HEIC sama sekali.
        return $file->store($directory, 'public');
    }

    /**
     * Konversi file HEIC lokal (termasuk file yang terlanjur tersimpan) menjadi JPEG di disk public.
     */
    public static function convertHeicPathToPublicJpg(string $sourcePath, string $directory): ?string
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory($directory);

        $relativeTarget = trim($directory, '/') . '/' . Str::random(40) . '.jpg';
        $targetPath = $disk->path($relativeTarget);

        if (self::convertWithSips($sourcePath, $targetPath)
            || self::convertWithImagick($sourcePath, $targetPath)
            || self::convertWithCli($sourcePath, $targetPath)) {
            return $relativeTarget;
        }

        if (is_file($targetPath)) {
            @unlink($targetPath);
        }

        return null;
    }

    public static function isHeic(UploadedFile $file): bool
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());

        return in_array($ext, self::HEIC_EXTENSIONS, true)
            || in_array($mime, self::HEIC_MIMES, true);
    }

    private static function convertWithSips(string $sourcePath, string $targetPath): bool
    {
        if (! is_executable('/usr/bin/sips')) {
            return false;
        }

        $process = new Process([
            '/usr/bin/sips',
            '-s', 'format', 'jpeg',
            '-s', 'formatOptions', '88',
            '-Z', '2048',
            $sourcePath,
            '--out', $targetPath,
        ]);
        $process->setTimeout(30);
        $process->run();

        return $process->isSuccessful() && is_file($targetPath) && filesize($targetPath) > 0;
    }

    private static function convertWithImagick(string $sourcePath, string $targetPath): bool
    {
        if (! class_exists(\Imagick::class)) {
            return false;
        }

        try {
            $imagick = new \Imagick($sourcePath);
            $imagick->autoOrient();
            $imagick->setImageFormat('jpeg');
            $imagick->setImageCompressionQuality(88);
            if ($imagick->getImageWidth() > 2048 || $imagick->getImageHeight() > 2048) {
                $imagick->thumbnailImage(2048, 2048, true);
            }
            $imagick->writeImage($targetPath);
            $imagick->clear();
            $imagick->destroy();

            return is_file($targetPath) && filesize($targetPath) > 0;
        } catch (\Throwable) {
            return false;
        }
    }

    private static function convertWithCli(string $sourcePath, string $targetPath): bool
    {
        $commands = [
            ['heif-convert', '-q', '88', $sourcePath, $targetPath],
            ['magick', $sourcePath, '-auto-orient', '-resize', '2048x2048>', '-quality', '88', $targetPath],
            ['convert', $sourcePath, '-auto-orient', '-resize', '2048x2048>', '-quality', '88', $targetPath],
        ];

        foreach ($commands as $cmd) {
            try {
                $process = new Process($cmd);
                $process->setTimeout(30);
                $process->run();

                if ($process->isSuccessful() && is_file($targetPath) && filesize($targetPath) > 0) {
                    return true;
                }
            } catch (\Throwable) {
                continue;
            }
        }

        return false;
    }
}
