<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrailRoute;
use App\Models\TrailRoutePhoto;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TrailRoutePhotoController extends Controller
{
    public function store(Request $request, TrailRoute $route): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ImageUpload::validationRules(12288),
        ]);

        $nextOrder = (int) $route->photos()->max('sort_order');

        foreach ($request->file('photos') as $file) {
            $nextOrder++;
            TrailRoutePhoto::create([
                'trail_route_id' => $route->id,
                'image_path' => ImageUpload::store($file, 'routes/gallery', 'photos'),
                'sort_order' => $nextOrder,
            ]);
        }

        return back()->with('status', 'Foto galeri ditambahkan.');
    }

    /**
     * Simpan urutan baru foto galeri (foto urutan pertama menjadi Foto Utama / Cover rute).
     */
    public function reorder(Request $request, TrailRoute $route): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['integer'],
        ]);

        $validIds = $route->photos()->pluck('id')->map(fn ($id) => (int) $id)->all();
        $orderedIds = array_values(array_intersect(
            array_map('intval', $validated['order']),
            $validIds
        ));

        DB::transaction(function () use ($route, $orderedIds): void {
            foreach ($orderedIds as $index => $photoId) {
                TrailRoutePhoto::where('trail_route_id', $route->id)
                    ->where('id', $photoId)
                    ->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json([
            'ok' => true,
            'order' => $orderedIds,
        ]);
    }

    /**
     * Ganti foto HEIC lama yang pecah di browser dengan hasil konversi JPG dari sisi klien.
     */
    public function convert(Request $request, TrailRoute $route, TrailRoutePhoto $photo): JsonResponse
    {
        abort_unless($photo->trail_route_id === $route->id, 404);

        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:12288'],
        ]);

        $file = $request->file('image');
        if (ImageUpload::isHeic($file)) {
            return response()->json(['ok' => false, 'message' => 'File hasil konversi masih berformat HEIC.'], 422);
        }

        $oldPath = $photo->image_path;
        $newPath = $file->store('routes/gallery', 'public');

        $photo->update(['image_path' => $newPath]);

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return response()->json([
            'ok' => true,
            'image_url' => $photo->fresh()->image_url,
        ]);
    }

    public function destroy(TrailRoute $route, TrailRoutePhoto $photo): RedirectResponse
    {
        abort_unless($photo->trail_route_id === $route->id, 404);

        Storage::disk('public')->delete($photo->image_path);
        $photo->delete();

        // Rapikan kembali nomor urut supaya foto pertama tetap jadi Foto Utama (#1).
        $remaining = $route->photos()->get();
        foreach ($remaining as $index => $item) {
            $item->update(['sort_order' => $index + 1]);
        }

        return back()->with('status', 'Foto galeri dihapus.');
    }
}
