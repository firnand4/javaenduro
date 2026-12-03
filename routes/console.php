<?php

use App\Models\TrailRoute;
use App\Models\TrailRoutePhoto;
use App\Support\ImageUpload;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('images:convert-heic', function () {
    if (! ImageUpload::hasServerConverter()) {
        $this->error('Konverter HEIC belum tersedia di server ini.');
        $this->line('Di VPS Ubuntu/Debian, jalankan: sudo apt update && sudo apt install -y libheif-examples');
        return 1;
    }

    $converted = 0;
    $failed = 0;
    $disk = Storage::disk('public');

    $photos = TrailRoutePhoto::where('image_path', 'like', '%.heic')
        ->orWhere('image_path', 'like', '%.heif')
        ->get();

    foreach ($photos as $photo) {
        $oldPath = $photo->image_path;
        $absOld = $disk->path($oldPath);

        if (! is_file($absOld)) {
            $this->warn("File tidak ditemukan untuk foto #{$photo->id}: {$oldPath}");
            $failed++;
            continue;
        }

        $newPath = ImageUpload::convertHeicPathToPublicJpg($absOld, 'routes/gallery');
        if ($newPath) {
            $photo->update(['image_path' => $newPath]);
            $disk->delete($oldPath);
            $this->info("OK foto #{$photo->id}: {$oldPath} -> {$newPath}");
            $converted++;
        } else {
            $this->error("Gagal konversi foto #{$photo->id}: {$oldPath}");
            $failed++;
        }
    }

    $routes = TrailRoute::where('map_image_path', 'like', '%.heic')
        ->orWhere('map_image_path', 'like', '%.heif')
        ->get();

    foreach ($routes as $route) {
        $oldPath = $route->map_image_path;
        $absOld = $disk->path($oldPath);
        if (! is_file($absOld)) {
            continue;
        }

        $newPath = ImageUpload::convertHeicPathToPublicJpg($absOld, 'routes/maps');
        if ($newPath) {
            $route->update(['map_image_path' => $newPath]);
            $disk->delete($oldPath);
            $this->info("OK peta rute #{$route->id}: {$oldPath} -> {$newPath}");
            $converted++;
        } else {
            $this->error("Gagal konversi peta rute #{$route->id}: {$oldPath}");
            $failed++;
        }
    }

    $this->info("Selesai. Berhasil dikonversi: {$converted}, gagal: {$failed}.");

    return $failed > 0 ? 1 : 0;
})->purpose('Konversi semua gambar HEIC/HEIF lama di storage menjadi JPG agar tampil di semua browser');
