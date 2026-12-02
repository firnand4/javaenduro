<?php

namespace App\Http\Controllers;

use App\Models\AboutContent;
use App\Models\EventPoster;
use App\Models\HeroSetting;
use App\Models\ScheduleEvent;
use App\Models\TrailRoute;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Tampilkan landing page JavaEnduro — komunitas trabas Malang, Jawa Timur.
     */
    public function index()
    {
        $menu = [
            ['id' => 'beranda', 'label' => 'Beranda'],
            ['id' => 'jadwal', 'label' => 'Jadwal'],
            ['id' => 'event-trabas', 'label' => 'Poster Event'],
            ['id' => 'rute', 'label' => 'Rute & Paket'],
            ['id' => 'galeri', 'label' => 'Galeri'],
            ['id' => 'tentang', 'label' => 'Tentang'],
            ['id' => 'kontak', 'label' => 'Kontak'],
        ];

        $stats = [
            ['num' => '1.480+', 'label' => 'KM jalur terpetakan'],
            ['num' => '102', 'label' => 'Rider aktif'],
            ['num' => '26', 'label' => 'Event / tahun'],
            ['num' => '6', 'label' => 'Gunung dijelajahi'],
        ];

        $hero = HeroSetting::current();
        $about = AboutContent::current();
        $routes = TrailRoute::ordered()->with('photos')->get();
        $schedule = ScheduleEvent::upcomingFirst()->get();

        // Section "Galeri" di beranda dipakai dari foto rute (Rute & Paket) — cuma rute
        // yang sudah punya foto galeri yang tampil di sini, jadi tidak ada tempelan kosong.
        $galleryRoutes = $routes->filter(fn (TrailRoute $route) => $route->photos->isNotEmpty())->values();

        // Ratakan semua foto dari tiap rute dengan urutan bergantian (round-robin) agar
        // galeri "Dokumentasi Trek Terakhir" langsung menampilkan variasi rute yang menarik.
        $galleryPhotos = collect();
        $maxPhotosPerRoute = $galleryRoutes->max(fn (TrailRoute $r) => $r->photos->count()) ?? 0;
        for ($i = 0; $i < $maxPhotosPerRoute; $i++) {
            foreach ($galleryRoutes as $route) {
                $photo = $route->photos->get($i);
                if ($photo) {
                    $galleryPhotos->push([
                        'id' => $photo->id,
                        'image_url' => $photo->image_url,
                        'route_id' => $route->id,
                        'route_name' => $route->name,
                        'difficulty' => $route->difficulty,
                        'distance' => $route->distance,
                        'elevation' => $route->elevation,
                        'caption' => $route->name,
                        'photo_number' => $i + 1,
                        'route_total' => $route->photos->count(),
                    ]);
                }
            }
        }

        $nextEvent = $schedule->firstWhere('event_date', '>=', today())
            ?? $schedule->first();

        // Semua poster tervalidasi (approved): dipisah menjadi Upcoming (tanggal >= hari ini,
        // urut tanggal terdekat dulu) dan Poster Archived (sudah melewati tanggal, urut terbaru dulu).
        $eventPosters = EventPoster::approved()->orderBy('event_date')->get();
        $upcomingEventPosters = $eventPosters->filter(fn (EventPoster $poster) => $poster->is_upcoming)->values();
        $archivedEventPosters = $eventPosters->reject(fn (EventPoster $poster) => $poster->is_upcoming)->sortByDesc('event_date')->values();
        $eventPostersByCategory = $upcomingEventPosters->groupBy('category');
        $displayEventPosters = $upcomingEventPosters->concat($archivedEventPosters)->values();

        $roadbookByCategory = $this->buildRoadbook($schedule, $eventPosters);

        $contacts = [
            ['label' => 'WhatsApp', 'sub' => '+62 81559998144', 'href' => 'https://wa.me/6281559998144', 'type' => 'whatsapp'],
            ['label' => 'Instagram', 'sub' => '@javaenduro', 'href' => 'https://instagram.com/javaenduro', 'type' => 'instagram'],
            ['label' => 'TikTok', 'sub' => '@javaenduro', 'href' => 'https://tiktok.com/@javaenduro', 'type' => 'tiktok'],
            ['label' => 'YouTube', 'sub' => '@javaenduro', 'href' => 'https://www.youtube.com/@javaenduro', 'type' => 'youtube'],
            ['label' => 'Email', 'sub' => 'javaenduro.24@gmail.com', 'href' => 'mailto:javaenduro.24@gmail.com', 'type' => 'email'],
        ];

        $whatsappUrl = 'https://wa.me/6281559998144';

        return view('welcome', compact(
            'menu', 'stats', 'hero', 'about', 'nextEvent', 'routes', 'roadbookByCategory', 'galleryRoutes', 'galleryPhotos', 'eventPosters', 'upcomingEventPosters', 'archivedEventPosters', 'displayEventPosters', 'eventPostersByCategory', 'contacts', 'whatsappUrl'
        ));
    }

    /**
     * Section "Jadwal Terdekat" mengambil dari dua sumber berbeda tergantung kategori —
     * event resmi (ScheduleEvent, dikelola admin) atau poster kontributor yang sudah divalidasi
     * (EventPoster). Di sini keduanya diseragamkan jadi satu bentuk baris: judul, lokasi, tanggal.
     * Event yang tanggalnya sudah lewat disembunyikan — cuma yang akan datang, dibatasi 5 terdekat.
     */
    private function buildRoadbook($schedule, $eventPosters): array
    {
        $roadbook = [];

        foreach (ScheduleEvent::CATEGORIES as $category) {
            $isPosterCategory = in_array($category, EventPoster::CATEGORIES, true);

            $items = $isPosterCategory
                ? $eventPosters->where('category', $category)->map(fn (EventPoster $poster) => [
                    'date' => $poster->event_date,
                    'day' => $poster->event_date->format('d'),
                    'month' => strtoupper($poster->event_date->locale('id')->isoFormat('MMM')),
                    'year' => $poster->event_date->format('Y'),
                    'date_label' => $poster->date_label,
                    'full_date_label' => $poster->event_date->locale('id')->isoFormat('DD MMM YYYY'),
                    'title' => $poster->display_title,
                    'location' => $poster->location_label,
                    'category' => $category,
                    'source' => 'poster',
                    'image_url' => $poster->image_url,
                    'is_upcoming' => $poster->is_upcoming,
                ])
                : $schedule->where('category', $category)->map(fn (ScheduleEvent $event) => [
                    'date' => $event->event_date,
                    'day' => $event->event_date->format('d'),
                    'month' => strtoupper($event->event_date->locale('id')->isoFormat('MMM')),
                    'year' => $event->event_date->format('Y'),
                    'date_label' => $event->date_label,
                    'full_date_label' => $event->full_date_label,
                    'title' => $event->name,
                    'location' => $event->location,
                    'category' => $category,
                    'source' => 'official',
                    'image_url' => null,
                    'is_upcoming' => $event->is_upcoming,
                ]);

            $upcoming = $items->where('is_upcoming', true)->sortBy('date')->values();

            $roadbook[$category] = [
                'items' => $upcoming->take(5)->values(),
                'total' => $upcoming->count(),
                'isPosterCategory' => $isPosterCategory,
                'seeAllUrl' => $isPosterCategory ? '#poster-' . Str::slug($category) : null,
            ];
        }

        return $roadbook;
    }
}
