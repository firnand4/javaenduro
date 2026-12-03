<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JavaEnduro — Info Jadwal Trabas &amp; Open Trip Trabas Adventure</title>
    <meta name="description" content="Pusat informasi jadwal event trabas se-Indonesia dan jadwal open trip trabas adventure JavaEnduro Malang. Cek tanggal, lokasi, poster event, dan pilihan rute.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script>
        (function () {
            try {
                if (localStorage.getItem('je_theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

<nav class="nav">
    <div class="wrap nav-row">
        <a href="#top" class="brand">@include('partials.brand-mark')</a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <ul class="menu">
            @foreach ($menu as $item)
                <li><a href="#{{ $item['id'] }}" class="js-nav-link" data-i18n="nav.{{ $item['id'] }}">{{ $item['label'] }}</a></li>
            @endforeach
            <li class="menu-mobile-cta">
                <a class="btn btn-solid" style="width:100%;" href="{{ route('contributor.dashboard') }}" data-i18n="nav.uploadFull">Upload Poster Event</a>
            </li>
        </ul>
        <div class="nav-actions">
            <div class="nav-utils">
                <button type="button" class="lang-toggle" id="lang-toggle" aria-label="Ganti bahasa Indonesia atau Inggris" title="Switch Language (ID / EN)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    <span class="lang-opt is-active" data-lang-opt="id">ID</span>
                    <span class="lang-pill-sep">/</span>
                    <span class="lang-opt" data-lang-opt="en">EN</span>
                </button>
                <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Ganti Dark Mode / Light Mode" title="Dark / Light Mode">
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
            </div>
            <a class="nav-cta" href="{{ route('contributor.dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <span data-i18n="nav.upload">Upload Poster</span>
            </a>
        </div>
        <label class="hamburger" for="nav-toggle" aria-label="Buka menu"><span></span></label>
    </div>
</nav>

<main id="top">
    <!-- HERO -->
    <section class="hero" id="beranda">
        @if ($hero->video_url)
            <video class="hero-bg-video" id="hero-bg-video" src="{{ $hero->video_url }}" autoplay muted loop playsinline></video>
            <div class="hero-bg-overlay"></div>
            <button type="button" class="hero-video-toggle" id="hero-video-toggle" aria-label="Jeda video latar">
                <svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14"/><rect x="14" y="5" width="4" height="14"/></svg>
            </button>
        @endif
        <div class="wrap">
            <div class="hero-grid">
                <div>
                    <span class="eyebrow eyebrow-dark" data-i18n="hero.eyebrow">Info Jadwal Trabas &amp; Open Trip Adventure</span>
                    <h1>TRABAS<br><span class="accent-line">CHILL ADVENTURE</span></h1>
                    <p class="hero-sub" data-i18n-html="hero.sub">
                        Pusat informasi <strong>jadwal event trabas</strong> dan <strong>jadwal open trip trabas adventure</strong> JavaEnduro di Malang &amp; lereng Semeru. Cek tanggal, lokasi, poster event, dan pilihan rute dalam satu halaman yang mudah dipahami.
                    </p>
                    <div class="hero-actions">
                        <a class="btn btn-solid" href="#jadwal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span data-i18n="hero.ctaSchedule">Lihat Jadwal Open Trip</span>
                        </a>
                        <a class="btn btn-ghost-light" href="#event-trabas">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span data-i18n="hero.ctaPosters">Poster Event Trabas</span>
                        </a>
                    </div>
                    <div class="hero-highlights">
                        <span class="hero-highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span data-i18n="hero.hl1">Jadwal terupdate &amp; tervalidasi</span>
                        </span>
                        <span class="hero-highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span data-i18n="hero.hl2">Open trip pemula hingga ekstrem</span>
                        </span>
                        <span class="hero-highlight-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span data-i18n="hero.hl3">Upload poster event gratis</span>
                        </span>
                    </div>
                </div>

                @if ($nextEvent)
                    <div class="hero-card">
                        <div class="hero-card-top">
                            <span class="hero-card-tag">
                                <span class="hero-card-dot"></span>
                                <span data-i18n="{{ $nextEvent->is_upcoming ? 'hero.nextEvent' : 'hero.latestEvent' }}">{{ $nextEvent->is_upcoming ? 'Jadwal Terdekat' : 'Agenda Terbaru' }}</span>
                            </span>
                            <span class="cat-pill opentrip">{{ $nextEvent->category }}</span>
                        </div>
                        <h2 class="hero-card-title">{{ $nextEvent->name }}</h2>
                        <ul class="hero-card-list">
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <div>
                                    <span class="meta-lbl" data-i18n="hero.dateLbl">Tanggal Pelaksanaan</span>
                                    <strong class="tabular">{{ $nextEvent->full_date_label }}</strong>
                                </div>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <div>
                                    <span class="meta-lbl" data-i18n="hero.locLbl">Titik Kumpul / Lokasi</span>
                                    <strong>{{ $nextEvent->location }}</strong>
                                </div>
                            </li>
                        </ul>
                        <div class="hero-card-footer">
                            <a class="btn btn-wa btn-sm" href="{{ $whatsappUrl }}?text={{ urlencode('Halo JavaEnduro, saya ingin tanya info jadwal: ' . $nextEvent->name) }}" target="_blank" rel="noopener" data-i18n="hero.askWa">
                                Tanya via WhatsApp
                            </a>
                            <a class="btn btn-outline btn-sm" href="#jadwal" data-i18n="hero.allSchedules">Semua Jadwal</a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="stat-strip">
                @foreach ($stats as $stat)
                    <div class="stat">
                        <span class="num tabular">{{ $stat['num'] }}</span>
                        <span class="lbl" data-i18n-text>{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PANDUAN CEPAT (3 Pilar Utama Website) -->
    <div class="guide-strip">
        <div class="wrap">
            <div class="guide-grid">
                <a href="#jadwal" class="guide-item">
                    <div class="guide-icon orange">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <h3 data-i18n="guide.1.title">1. Cek Jadwal Open Trip</h3>
                        <p data-i18n="guide.1.desc">Lihat tanggal open trip JavaEnduro, trabas baksos, dan race adventure terdekat.</p>
                    </div>
                </a>
                <a href="#event-trabas" class="guide-item">
                    <div class="guide-icon green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <div>
                        <h3 data-i18n="guide.2.title">2. Cari Poster Event Trabas</h3>
                        <p data-i18n="guide.2.desc">Filter berdasarkan kategori atau cari nama kota untuk lihat detail poster event.</p>
                    </div>
                </a>
                <a href="#rute" class="guide-item">
                    <div class="guide-icon sky">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                    </div>
                    <div>
                        <h3 data-i18n="guide.3.title">3. Pilih Rute Adventure</h3>
                        <p data-i18n="guide.3.desc">Bandingkan tingkat kesulitan, jarak, dan elevasi jalur sebelum gabung open trip.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- JADWAL OPEN TRIP & EVENT TRABAS -->
    <section class="section" id="jadwal">
        <div class="wrap">
            <div class="section-head-row">
                <div class="section-head">
                    <span class="eyebrow" data-i18n="schedule.eyebrow">Jadwal Terdekat</span>
                    <h2 data-i18n="schedule.title">Jadwal Open Trip &amp; Event Trabas</h2>
                    <p data-i18n="schedule.desc">Pilih kategori di bawah untuk melihat 5 jadwal terdekat yang akan datang secara cepat dan ringkas.</p>
                </div>
                <a href="{{ $whatsappUrl }}?text={{ urlencode('Halo JavaEnduro, saya mau tanya jadwal Open Trip Trabas terbaru.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm" data-i18n="schedule.bookWa">
                    Booking Open Trip (WA)
                </a>
            </div>

            @php
                $categorySlugs = [
                    'Open Trip Trabas Javaenduro' => 'opentrip',
                    'Trabas Baksos Adventure' => 'baksos',
                    'Race Adventure' => 'race',
                ];
            @endphp

            <div class="schedule-tabs" role="tablist" aria-label="Kategori Jadwal">
                @foreach (\App\Models\ScheduleEvent::CATEGORIES as $category)
                    @php
                        $group = $roadbookByCategory[$category];
                        $tabKey = $categorySlugs[$category] ?? \Illuminate\Support\Str::slug($category);
                    @endphp
                    <button type="button"
                            class="schedule-tab js-schedule-tab {{ $loop->first ? 'is-active' : '' }}"
                            role="tab"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            data-tab="{{ $tabKey }}">
                        <span>{{ $category }}</span>
                        <span class="schedule-tab-count tabular">{{ $group['total'] }}</span>
                    </button>
                @endforeach
            </div>

            @foreach (\App\Models\ScheduleEvent::CATEGORIES as $category)
                @php
                    $group = $roadbookByCategory[$category];
                    $tabKey = $categorySlugs[$category] ?? \Illuminate\Support\Str::slug($category);
                @endphp
                <div class="schedule-panel js-schedule-panel {{ $loop->first ? 'is-active' : '' }}" data-panel="{{ $tabKey }}" role="tabpanel">
                    <div class="schedule-panel-desc">
                        <span data-i18n-text>{{ \App\Models\ScheduleEvent::CATEGORY_DESCRIPTIONS[$category] }}</span>
                        @if ($group['isPosterCategory'])
                            <a href="#event-trabas" class="btn btn-outline btn-sm js-jump-poster-filter" data-filter="{{ $category }}" data-i18n="schedule.seeAllPosters">
                                Lihat Semua Poster →
                            </a>
                        @endif
                    </div>

                    @if ($group['items']->isEmpty())
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <h3 data-i18n="schedule.emptyTitle">Belum ada jadwal mendatang di kategori ini</h3>
                            <p data-i18n="schedule.emptyDesc">Jadwal baru akan segera diperbarui. Kamu bisa cek daftar poster event di bawah atau hubungi admin untuk request jadwal open trip.</p>
                            <div class="empty-state-actions">
                                @if ($group['isPosterCategory'])
                                    <a href="#event-trabas" class="btn btn-solid btn-sm js-jump-poster-filter" data-filter="{{ $category }}" data-i18n="schedule.seePosterList">Lihat Daftar Poster</a>
                                    <a href="{{ route('contributor.dashboard') }}" class="btn btn-outline btn-sm" data-i18n="nav.uploadFull">Upload Poster Event</a>
                                @else
                                    <a href="{{ $whatsappUrl }}?text={{ urlencode('Halo JavaEnduro, saya mau request jadwal Open Trip Trabas Adventure.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm" data-i18n="schedule.reqOpenTrip">Request Open Trip via WA</a>
                                    <a href="#rute" class="btn btn-outline btn-sm" data-i18n="schedule.seeRoutes">Lihat Pilihan Rute</a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="schedule-list">
                            @foreach ($group['items'] as $item)
                                <div class="schedule-card">
                                    <div class="date-badge tabular">
                                        <span class="day">{{ $item['day'] }}</span>
                                        <span class="month">{{ $item['month'] }}</span>
                                    </div>
                                    <div class="schedule-info">
                                        <div class="schedule-badges">
                                            <span class="cat-pill {{ $tabKey }}">{{ $category }}</span>
                                            <span style="font-size:0.78rem; color:var(--ink-faint); font-weight:600;" class="tabular">{{ $item['full_date_label'] }}</span>
                                        </div>
                                        <h3 class="schedule-title">{{ $item['title'] }}</h3>
                                        <div class="schedule-loc">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <span>{{ $item['location'] }}</span>
                                        </div>
                                    </div>
                                    <div class="schedule-action">
                                        @if ($item['source'] === 'poster' && $item['image_url'])
                                            <button type="button"
                                                    class="btn btn-outline btn-sm js-poster-trigger"
                                                    data-image="{{ $item['image_url'] }}"
                                                    data-title="{{ $item['title'] }}"
                                                    data-date="{{ $item['date_label'] }}"
                                                    data-loc="{{ $item['location'] }}"
                                                    data-category="{{ $category }}"
                                                    data-i18n="schedule.viewPoster">
                                                Lihat Poster
                                            </button>
                                        @else
                                            <a href="{{ $whatsappUrl }}?text={{ urlencode('Halo JavaEnduro, saya ingin daftar Open Trip: ' . $item['title'] . ' (' . $item['full_date_label'] . ')') }}"
                                               target="_blank" rel="noopener"
                                               class="btn btn-solid btn-sm"
                                               data-i18n="schedule.joinWa">
                                                Daftar / Tanya WA
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <!-- POSTER EVENT TRABAS -->
    <section class="section section-alt" id="event-trabas">
        <div class="wrap">
            <div class="section-head-row">
                <div class="section-head">
                    <span class="eyebrow" data-i18n="poster.eyebrow">Poster Event Trabas</span>
                    <h2 data-i18n="poster.title">Info Poster Event Se-Indonesia</h2>
                    <p data-i18n="poster.desc">Klik poster untuk memperbesar detail acara. Semua poster diunggah kontributor &amp; panitia event lalu divalidasi admin sebelum tayang.</p>
                </div>
                <a href="{{ route('contributor.dashboard') }}" class="btn btn-solid">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span data-i18n="nav.uploadFull">Upload Poster Event</span>
                </a>
            </div>

            <div class="poster-toolbar">
                <div class="filter-pills" role="group" aria-label="Filter Kategori Poster">
                    <button type="button" class="filter-pill is-active js-poster-filter" data-filter="upcoming">
                        <span data-i18n="poster.filterUpcoming">Upcoming</span> ({{ $upcomingEventPosters->count() }})
                    </button>
                    @foreach (\App\Models\EventPoster::CATEGORIES as $category)
                        @php $catCount = $eventPostersByCategory->get($category, collect())->count(); @endphp
                        <button type="button"
                                class="filter-pill js-poster-filter"
                                id="poster-{{ \Illuminate\Support\Str::slug($category) }}"
                                data-filter="{{ $category }}">
                            {{ $category }} ({{ $catCount }})
                        </button>
                    @endforeach
                    <button type="button" class="filter-pill js-poster-filter" id="poster-archived" data-filter="archived">
                        <span data-i18n="poster.filterArchived">Poster Archived</span> ({{ $archivedEventPosters->count() }})
                    </button>
                </div>

                <div class="poster-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="poster-search-input" placeholder="Cari nama event, kota, provinsi..." data-i18n-placeholder="poster.searchPlaceholder" aria-label="Cari poster event trabas">
                </div>
            </div>

            @if ($eventPosters->isEmpty())
                <div class="empty-state">
                    <h3 data-i18n="poster.emptyTitle">Belum ada poster event yang tayang</h3>
                    <p data-i18n="poster.emptyDesc">Jadilah panitia atau kontributor pertama yang membagikan informasi poster event trabas di sini.</p>
                    <div class="empty-state-actions">
                        <a href="{{ route('contributor.dashboard') }}" class="btn btn-solid btn-sm" data-i18n="poster.uploadNow">Upload Poster Sekarang</a>
                    </div>
                </div>
            @else
                <div class="poster-grid" id="poster-grid">
                    @foreach ($displayEventPosters as $poster)
                        <button type="button"
                                class="poster-card js-poster-trigger js-poster-item"
                                data-status="{{ $poster->is_upcoming ? 'upcoming' : 'archived' }}"
                                data-category="{{ $poster->category }}"
                                data-search="{{ strtolower($poster->display_title . ' ' . $poster->location_label . ' ' . $poster->category . ' ' . $poster->date_label) }}"
                                data-image="{{ $poster->image_url }}"
                                data-title="{{ $poster->display_title }}"
                                data-date="{{ $poster->date_label }}"
                                data-loc="{{ $poster->location_label }}"
                                aria-label="Lihat poster {{ $poster->display_title }} di {{ $poster->location_label }}, {{ $poster->date_label }}"
                                @if (! $poster->is_upcoming) hidden @endif>
                            <div class="poster-thumb">
                                <img src="{{ $poster->image_url }}" alt="Poster {{ $poster->display_title }}" loading="lazy">
                                <div class="poster-thumb-badges">
                                    <span class="poster-badge-cat" data-i18n-text>{{ $poster->category === 'Trabas Baksos Adventure' ? 'Baksos' : 'Race Adventure' }}</span>
                                    <span class="poster-badge-status {{ $poster->is_upcoming ? 'upcoming' : 'done' }}" data-i18n-text>
                                        {{ $poster->event_status_label }}
                                    </span>
                                </div>
                            </div>
                            <div class="poster-body">
                                <span class="poster-date tabular">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    {{ $poster->date_label }}
                                </span>
                                <span class="poster-title">{{ $poster->display_title }}</span>
                                <span class="poster-loc">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $poster->location_label }}</span>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="empty-state" id="poster-no-results" @if ($upcomingEventPosters->isNotEmpty()) hidden @endif style="margin-top:1rem;">
                    <h3 data-i18n="poster.notFoundTitle">Poster tidak ditemukan</h3>
                    <p data-i18n="poster.notFoundDesc">Belum ada poster yang cocok pada filter ini. Coba ganti kata kunci pencarian atau pilih filter "Upcoming" / "Poster Archived".</p>
                </div>
            @endif

            <div class="contrib-banner">
                <div>
                    <h3 data-i18n="poster.bannerTitle">Punya Event Trabas, Baksos, atau Race Adventure?</h3>
                    <p data-i18n="poster.bannerDesc">Bagikan poster event komunitas kamu di JavaEnduro secara gratis agar mudah ditemukan rider trail dari seluruh Indonesia.</p>
                </div>
                <a href="{{ route('contributor.register') }}" class="btn btn-solid" data-i18n="poster.bannerCta">Daftar &amp; Upload Poster</a>
            </div>
        </div>
    </section>

    <!-- RUTE & PAKET OPEN TRIP -->
    <section class="section" id="rute">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow" data-i18n="route.eyebrow">Rute &amp; Paket Open Trip</span>
                <h2 data-i18n="route.title">Pilih Destinasi Trabas Favoritmu</h2>
                <p data-i18n="route.desc">Empat karakter medan pilihan JavaEnduro di Malang &amp; lereng Semeru — mulai dari jalur ramah pemula hingga medan ekstrem. Klik kartu untuk melihat peta jalur, video teaser, dan galeri foto.</p>
            </div>
            <div class="route-grid">
                @foreach ($routes as $route)
                    @php
                        $diffSlug = strtolower($route->difficulty);
                        $coverPhoto = $route->photos->first();
                    @endphp
                    <button type="button" class="route-card js-route-trigger" data-target="route-detail-{{ $route->id }}" aria-label="Lihat detail {{ $route->name }}">
                        <div class="route-card-media">
                            @if ($coverPhoto)
                                <img class="route-card-img js-route-cover-img" src="{{ $coverPhoto->image_url }}" alt="Foto rute {{ $route->name }}" loading="lazy">
                            @else
                                <div class="route-card-placeholder">
                                    @include('partials.trail-icon', ['icon' => $route->icon])
                                </div>
                            @endif
                        </div>
                        <div class="route-card-body">
                            <div class="route-card-top">
                                <span class="route-icon-mark">
                                    @include('partials.trail-icon', ['icon' => $route->icon])
                                </span>
                                <span class="diff diff-{{ $diffSlug }}" data-i18n-text>{{ $route->difficulty }}</span>
                            </div>
                            <h3>{{ $route->name }}</h3>
                            <div class="route-meta-pills tabular">
                                <span class="route-meta-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/></svg>
                                    {{ $route->distance }}
                                </span>
                                <span class="route-meta-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>
                                    {{ $route->elevation }}
                                </span>
                                @if ($route->photos->isNotEmpty())
                                    <span class="route-meta-pill">{{ $route->photos->count() }} <span data-i18n="common.photos">Foto</span></span>
                                @endif
                            </div>
                            <p data-i18n-text>{{ $route->short_description }}</p>
                            <span class="route-card-cta" data-i18n="route.viewDetail">Lihat Detail Rute →</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    @foreach ($routes as $route)
        @php $diffSlug = strtolower($route->difficulty); @endphp
        <dialog id="route-detail-{{ $route->id }}" class="route-detail-dialog">
            <button type="button" class="route-detail-close" aria-label="Tutup">&times;</button>
            <div class="route-detail-head">
                <span class="diff diff-{{ $diffSlug }}" data-i18n-text>{{ $route->difficulty }}</span>
                <h3>{{ $route->name }}</h3>
                <div class="route-meta-pills tabular">
                    <span class="route-meta-pill"><span data-i18n="route.distanceLbl">Jarak</span>: {{ $route->distance }}</span>
                    <span class="route-meta-pill"><span data-i18n="route.elevationLbl">Elevasi</span>: {{ $route->elevation }}</span>
                </div>
            </div>
            <p class="route-detail-desc" data-i18n-text>{{ $route->description }}</p>
            <div class="route-detail-cta">
                <a class="btn btn-wa btn-sm"
                   href="{{ $whatsappUrl }}?text={{ urlencode('Halo JavaEnduro, saya tertarik gabung Open Trip rute: ' . $route->name) }}"
                   target="_blank" rel="noopener"
                   data-i18n="route.bookRouteWa">
                    Tanya / Booking Rute Ini via WhatsApp
                </a>
            </div>

            @if ($route->map_image_url)
                <div class="route-detail-section">
                    <h4 data-i18n="route.mapTitle">Peta Jalur</h4>
                    <img src="{{ $route->map_image_url }}" alt="Peta jalur {{ $route->name }}" loading="lazy">
                </div>
            @endif

            @if ($route->has_teaser_video)
                <div class="route-detail-section">
                    <h4 data-i18n="route.videoTitle">Video Teaser</h4>
                    @if ($route->teaser_video_url)
                        <video src="{{ $route->teaser_video_url }}" controls playsinline></video>
                    @else
                        <div class="route-detail-video-embed">
                            <iframe src="{{ $route->teaser_youtube_embed_url }}" title="Video teaser {{ $route->name }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif
                </div>
            @endif

            @if ($route->photos->isNotEmpty())
                <div class="route-detail-section" data-section="gallery">
                    <h4 data-i18n="route.galleryTitle">Galeri Foto</h4>
                    <div class="route-detail-gallery">
                        @foreach ($route->photos as $photo)
                            <img src="{{ $photo->image_url }}" alt="Foto {{ $route->name }}" loading="lazy">
                        @endforeach
                    </div>
                </div>
            @endif
        </dialog>
    @endforeach

    <!-- GALERI -->
    <section class="section section-alt" id="galeri">
        <div class="wrap">
            <div class="section-head-row">
                <div class="section-head">
                    <span class="eyebrow" data-i18n="gallery.eyebrow">Galeri Momen</span>
                    <h2 data-i18n="gallery.title">Dokumentasi Trek Terakhir</h2>
                    <p data-i18n="gallery.desc">Rasakan langsung keseruan jalur open trip JavaEnduro. Filter berdasarkan rute atau klik foto mana saja untuk melihat mode layar penuh &amp; slideshow.</p>
                </div>
                @if ($galleryPhotos->isNotEmpty())
                    <button type="button" class="btn btn-solid" id="gal-start-slideshow">
                        <svg viewBox="0 0 24 24" fill="currentColor" style="width:16px;height:16px;"><path d="M8 5v14l11-7z"/></svg>
                        <span><span data-i18n="gallery.playSlideshow">Putar Slideshow</span> ({{ $galleryPhotos->count() }} <span data-i18n="common.photos">Foto</span>)</span>
                    </button>
                @endif
            </div>

            @if ($galleryPhotos->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <h3 data-i18n="gallery.emptyTitle">Belum ada foto dokumentasi</h3>
                    <p data-i18n="gallery.emptyDesc">Tambahkan foto dokumentasi melalui halaman edit rute di panel admin agar tampil di sini.</p>
                </div>
            @else
                <div class="gal-toolbar">
                    <div class="filter-pills" role="group" aria-label="Filter Dokumentasi Berdasarkan Rute">
                        <button type="button" class="filter-pill is-active js-gal-filter" data-route="all">
                            <span data-i18n="gallery.allRoutes">Semua Rute</span> ({{ $galleryPhotos->count() }})
                        </button>
                        @foreach ($galleryRoutes as $route)
                            <button type="button" class="filter-pill js-gal-filter" data-route="{{ $route->id }}">
                                {{ $route->name }} ({{ $route->photos->count() }})
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="gal-bento" id="gal-bento">
                    @foreach ($galleryPhotos->take(4) as $photo)
                        @php
                            $diffSlug = strtolower($photo['difficulty']);
                        @endphp
                        <button type="button"
                                class="gal-card js-gal-slot"
                                data-slot="{{ $loop->index }}"
                                data-photo-id="{{ $photo['id'] }}"
                                aria-label="Lihat foto {{ $photo['route_name'] }}">
                            <img class="gal-img-base" src="{{ $photo['image_url'] }}" alt="{{ $photo['route_name'] }}" loading="lazy">
                            <img class="gal-img-next" src="" alt="" aria-hidden="true">
                            <div class="gal-card-top">
                                <span class="gal-route-tag">
                                    <span class="gal-route-dot js-slot-dot {{ $diffSlug }}"></span>
                                    <span class="js-slot-tag">{{ $photo['route_name'] }}</span>
                                </span>
                                <span class="gal-zoom-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                    <span data-i18n="gallery.expand">Perbesar</span>
                                </span>
                            </div>
                            <div class="gal-card-bottom">
                                <span class="gal-card-title js-slot-title">{{ $photo['route_name'] }}</span>
                                <span class="gal-card-meta tabular js-slot-meta">
                                    <span>{{ $photo['difficulty'] }}</span>
                                    <span class="gal-meta-sep">•</span>
                                    <span>{{ $photo['distance'] }}</span>
                                    <span class="gal-meta-sep">•</span>
                                    <span>{{ $photo['elevation'] }}</span>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <script type="application/json" id="gal-photos-data">@json($galleryPhotos->values())</script>

                <div class="gal-social-strip">
                    <div class="gal-social-copy">
                        <div class="gal-social-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </div>
                        <div>
                            <strong data-i18n="gallery.socialTitle">Ingin lihat lebih banyak video &amp; dokumentasi trabas?</strong>
                            <span data-i18n="gallery.socialDesc">Ikuti keseruan rider JavaEnduro setiap pekan di Instagram &amp; TikTok resmi kami.</span>
                        </div>
                    </div>
                    <div class="gal-social-actions">
                        <a href="https://instagram.com/javaenduro" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Instagram @javaenduro</a>
                        <a href="https://tiktok.com/@javaenduro" target="_blank" rel="noopener" class="btn btn-forest btn-sm">TikTok @javaenduro</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- TENTANG -->
    <section class="section" id="tentang">
        <div class="wrap about-grid">
            <div class="about-graphic" role="img" aria-label="Foto komunitas JavaEnduro" style="--graphic-caption: '{{ $about->graphic_caption }}';">
                @if ($about->image_url)
                    <img src="{{ $about->image_url }}" alt="Foto komunitas JavaEnduro" loading="lazy">
                @endif
            </div>
            <div class="about-copy">
                <span class="eyebrow" data-i18n="about.eyebrow">Tentang JavaEnduro</span>
                <h2>{{ $about->heading }}</h2>
                <p data-i18n-text>{{ $about->paragraph_1 }}</p>
                <p data-i18n-text>{{ $about->paragraph_2 }}</p>
                <div class="value-row">
                    @foreach ($about->value_chips as $chip)
                        <span class="value-chip" data-i18n-text>{{ $chip }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="section section-alt" id="kontak">
        <div class="wrap">
            <div class="contact">
                <div>
                    <span class="eyebrow" data-i18n="contact.eyebrow">Basecamp &amp; Kontak</span>
                    <h2 data-i18n="contact.title">Hubungi JavaEnduro</h2>
                    <p class="contact-note" data-i18n="contact.desc">Mau gabung open trip, tanya kondisi jalur terbaru, atau kirim info kerja sama event trabas? Hubungi kami lewat kanal resmi berikut.</p>

                    <div class="contact-map">
                        <iframe
                            src="https://www.google.com/maps?q=-8.0717568,112.7572785&z=17&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                            title="Peta lokasi Javaenduro Basecamp"></iframe>
                        <a class="contact-map-link" href="https://maps.app.goo.gl/KRxRi2roodBkAqrw9" target="_blank" rel="noopener" data-i18n="contact.openMaps">Buka di Google Maps →</a>
                    </div>
                </div>
                <div class="contact-links">
                    @foreach ($contacts as $contact)
                        @php
                            $isWa = ($contact['type'] ?? '') === 'whatsapp';
                            $abbr = strtoupper(substr($contact['label'], 0, 2));
                        @endphp
                        <a href="{{ $contact['href'] }}" target="_blank" rel="noopener" class="contact-card {{ $isWa ? 'is-primary' : '' }}">
                            <div class="contact-card-left">
                                <span class="contact-badge-icon">{{ $abbr }}</span>
                                <div>
                                    <strong>{{ $contact['label'] }}</strong>
                                    <span class="sub">{{ $contact['sub'] }}</span>
                                </div>
                            </div>
                            <span class="contact-arrow">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="wrap foot-row">
            <span>© {{ date('Y') }} <strong>JAVAENDURO</strong> — Trabas Chill Adventure</span>
            <span data-i18n="footer.loc">Basecamp Poncokusumo, Malang, Jawa Timur</span>
        </div>
    </footer>
</main>

<!-- Lightbox poster -->
<dialog id="poster-lightbox" class="poster-lightbox">
    <button type="button" class="poster-lightbox-close" aria-label="Tutup">&times;</button>
    <img id="poster-lightbox-img" src="" alt="">
    <div class="poster-lightbox-meta">
        <span class="eyebrow" id="poster-lightbox-category" style="align-self:flex-start;"></span>
        <span class="poster-lightbox-title" id="poster-lightbox-title"></span>
        <span class="poster-lightbox-loc" id="poster-lightbox-loc"></span>
        <span class="poster-lightbox-date tabular" id="poster-lightbox-date"></span>
    </div>
</dialog>

<!-- Cinema Lightbox Galeri Dokumentasi -->
<dialog id="gallery-lightbox" class="gallery-lightbox" aria-label="Penampil Dokumentasi Trek">
    <div class="glb-topbar">
        <span class="glb-counter tabular" id="glb-counter">1 / 1</span>
        <div class="glb-topbar-actions">
            <button type="button" class="glb-icon-btn" id="glb-play-btn" aria-label="Putar slideshow otomatis">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                <span>Slideshow</span>
            </button>
            <button type="button" class="glb-icon-btn glb-close" id="glb-close-btn" aria-label="Tutup">&times;</button>
        </div>
    </div>

    <div class="glb-stage" id="glb-stage">
        <button type="button" class="glb-nav glb-prev" id="glb-prev-btn" aria-label="Foto sebelumnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <img id="glb-img" src="" alt="">
        <button type="button" class="glb-nav glb-next" id="glb-next-btn" aria-label="Foto berikutnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
    </div>

    <div class="glb-footer">
        <div class="glb-meta-row">
            <div>
                <div class="glb-title" id="glb-title"></div>
                <div class="glb-sub tabular" id="glb-sub"></div>
            </div>
            <button type="button" class="btn btn-solid btn-sm" id="glb-open-route-btn" data-i18n="route.viewDetail">Lihat Detail Rute →</button>
        </div>
        <div class="glb-thumbs" id="glb-thumbs"></div>
    </div>
</dialog>

<script>
    (function () {
        // Tutup menu mobile otomatis saat link navigasi diklik.
        var navToggle = document.getElementById('nav-toggle');
        document.querySelectorAll('.js-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (navToggle) navToggle.checked = false;
            });
        });
    })();

    (function () {
        // Tab kategori pada section Jadwal Open Trip & Event Trabas.
        var tabs = document.querySelectorAll('.js-schedule-tab');
        var panels = document.querySelectorAll('.js-schedule-panel');
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.dataset.tab;
                tabs.forEach(function (t) {
                    var active = t.dataset.tab === target;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panels.forEach(function (p) {
                    p.classList.toggle('is-active', p.dataset.panel === target);
                });
            });
        });
    })();

    (function () {
        // Filter kategori + pencarian real-time pada section Poster Event Trabas.
        var filterBtns = document.querySelectorAll('.js-poster-filter');
        var jumpBtns = document.querySelectorAll('.js-jump-poster-filter');
        var searchInput = document.getElementById('poster-search-input');
        var items = document.querySelectorAll('.js-poster-item');
        var noResults = document.getElementById('poster-no-results');
        var activeFilter = 'upcoming';

        function applyPosterFilters() {
            var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var visibleCount = 0;

            items.forEach(function (item) {
                var isArchived = item.dataset.status === 'archived';
                var matchFilter = activeFilter === 'upcoming'
                    ? !isArchived
                    : activeFilter === 'archived'
                        ? isArchived
                        : (!isArchived && item.dataset.category === activeFilter);
                var matchQuery = !query || (item.dataset.search || '').indexOf(query) !== -1;
                var show = matchFilter && matchQuery;
                item.hidden = !show;
                if (show) visibleCount++;
            });

            if (noResults) {
                noResults.hidden = visibleCount > 0 || items.length === 0;
            }
        }

        function setFilter(cat) {
            activeFilter = cat;
            filterBtns.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.dataset.filter === cat);
            });
            applyPosterFilters();
        }

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () { setFilter(btn.dataset.filter); });
        });

        jumpBtns.forEach(function (btn) {
            btn.addEventListener('click', function () { setFilter(btn.dataset.filter); });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyPosterFilters);
        }

        applyPosterFilters();
    })();

    (function () {
        // Dialog detail rute.
        document.querySelectorAll('.js-route-trigger').forEach(function (card) {
            card.addEventListener('click', function () {
                var dialog = document.getElementById(card.dataset.target);
                if (!dialog) return;
                dialog.showModal();
                if (card.dataset.scrollTo === 'gallery') {
                    var gallerySection = dialog.querySelector('[data-section="gallery"]');
                    if (gallerySection) {
                        var scrollToGallery = function () { gallerySection.scrollIntoView({ block: 'start' }); };
                        var images = dialog.querySelectorAll('img');
                        var pending = 0;
                        images.forEach(function (img) {
                            if (!img.complete) {
                                pending++;
                                var done = function () { if (--pending === 0) scrollToGallery(); };
                                img.addEventListener('load', done, { once: true });
                                img.addEventListener('error', done, { once: true });
                            }
                        });
                        if (pending === 0) {
                            scrollToGallery();
                        } else {
                            setTimeout(scrollToGallery, 400);
                        }
                    }
                }
            });
        });

        document.querySelectorAll('.route-detail-dialog').forEach(function (dialog) {
            var closeBtn = dialog.querySelector('.route-detail-close');
            if (closeBtn) closeBtn.addEventListener('click', function () { dialog.close(); });

            dialog.addEventListener('click', function (e) {
                var r = dialog.getBoundingClientRect();
                var inside = e.clientY >= r.top && e.clientY <= r.bottom && e.clientX >= r.left && e.clientX <= r.right;
                if (!inside) dialog.close();
            });

            dialog.addEventListener('close', function () {
                var video = dialog.querySelector('video');
                if (video) video.pause();
            });
        });
    })();

    (function () {
        // Kontrol putar/jeda video latar hero.
        var video = document.getElementById('hero-bg-video');
        var toggle = document.getElementById('hero-video-toggle');
        if (!video || !toggle) return;

        var playIcon = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 5l13 7-13 7z"/></svg>';
        var pauseIcon = '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14"/><rect x="14" y="5" width="4" height="14"/></svg>';

        function setToggleState(playing) {
            toggle.innerHTML = playing ? pauseIcon : playIcon;
            toggle.setAttribute('aria-label', playing ? 'Jeda video latar' : 'Putar video latar');
        }

        toggle.addEventListener('click', function () {
            if (video.paused) { video.play(); } else { video.pause(); }
        });
        video.addEventListener('play', function () { setToggleState(true); });
        video.addEventListener('pause', function () { setToggleState(false); });

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            video.pause();
        }
    })();

    (function () {
        // Lightbox poster event.
        var lightbox = document.getElementById('poster-lightbox');
        if (!lightbox) return;

        var img = document.getElementById('poster-lightbox-img');
        var title = document.getElementById('poster-lightbox-title');
        var loc = document.getElementById('poster-lightbox-loc');
        var date = document.getElementById('poster-lightbox-date');
        var category = document.getElementById('poster-lightbox-category');

        document.querySelectorAll('.js-poster-trigger').forEach(function (card) {
            card.addEventListener('click', function () {
                img.src = card.dataset.image;
                img.alt = 'Poster ' + card.dataset.title;
                title.textContent = card.dataset.title;
                loc.textContent = card.dataset.loc;
                date.textContent = card.dataset.date;
                category.textContent = card.dataset.category;
                lightbox.showModal();
            });
        });

        lightbox.querySelector('.poster-lightbox-close').addEventListener('click', function () {
            lightbox.close();
        });

        lightbox.addEventListener('click', function (e) {
            var r = lightbox.getBoundingClientRect();
            var insideDialog = e.clientY >= r.top && e.clientY <= r.bottom && e.clientX >= r.left && e.clientX <= r.right;
            if (!insideDialog) lightbox.close();
        });
    })();

    (function () {
        // Galeri Dokumentasi Trek Terakhir: maksimal 4 kartu bento, rotasi foto acak halus (crossfade),
        // filter per rute, dan cinema lightbox layar penuh dengan slideshow & swipe.
        var dataEl = document.getElementById('gal-photos-data');
        var slots = Array.prototype.slice.call(document.querySelectorAll('.js-gal-slot'));
        if (!dataEl || !slots.length) return;

        var allPhotos = [];
        try { allPhotos = JSON.parse(dataEl.textContent || '[]'); } catch (e) { allPhotos = []; }
        if (!allPhotos.length) return;

        var bentoEl = document.getElementById('gal-bento');
        var filterBtns = document.querySelectorAll('.js-gal-filter');
        var startSlideshowBtn = document.getElementById('gal-start-slideshow');
        var glb = document.getElementById('gallery-lightbox');
        var glbImg = document.getElementById('glb-img');
        var glbTitle = document.getElementById('glb-title');
        var glbSub = document.getElementById('glb-sub');
        var glbCounter = document.getElementById('glb-counter');
        var glbThumbs = document.getElementById('glb-thumbs');
        var glbPrev = document.getElementById('glb-prev-btn');
        var glbNext = document.getElementById('glb-next-btn');
        var glbClose = document.getElementById('glb-close-btn');
        var glbPlay = document.getElementById('glb-play-btn');
        var glbOpenRoute = document.getElementById('glb-open-route-btn');
        var glbStage = document.getElementById('glb-stage');

        var activeRoute = 'all';
        var pool = allPhotos.slice();
        var slotPhotos = [];
        var lastSwappedSlot = -1;
        var isHoveringBento = false;
        var randomTimer = null;
        var currentPos = 0;
        var slideTimer = null;
        var touchStartX = null;
        var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function applyBentoLayout(visibleCount) {
            slots.forEach(function (slot, idx) {
                var show = idx < visibleCount;
                slot.hidden = !show;
                slot.classList.remove('is-featured', 'is-wide', 'is-tall');
                if (!show) return;

                if (visibleCount === 1) {
                    slot.classList.add('is-featured');
                } else if (visibleCount === 2) {
                    slot.classList.add('is-wide');
                } else if (visibleCount === 3) {
                    if (idx === 0) slot.classList.add('is-featured');
                    else slot.classList.add('is-wide');
                } else {
                    if (idx === 0) slot.classList.add('is-featured');
                    else if (idx === 3) slot.classList.add('is-wide');
                }
            });
        }

        function setSlotMeta(slot, photo) {
            slot.dataset.photoId = String(photo.id);
            slot.setAttribute('aria-label', 'Lihat foto ' + photo.route_name);

            var dot = slot.querySelector('.js-slot-dot');
            if (dot) dot.className = 'gal-route-dot js-slot-dot ' + String(photo.difficulty || '').toLowerCase();

            var tag = slot.querySelector('.js-slot-tag');
            if (tag) tag.textContent = photo.route_name;

            var title = slot.querySelector('.js-slot-title');
            if (title) title.textContent = photo.route_name;

            var meta = slot.querySelector('.js-slot-meta');
            if (meta) {
                var diffLabel = window.jeTranslateTerm ? window.jeTranslateTerm(photo.difficulty) : photo.difficulty;
                meta.innerHTML =
                    '<span>' + diffLabel + '</span>' +
                    '<span class="gal-meta-sep">•</span>' +
                    '<span>' + photo.distance + '</span>' +
                    '<span class="gal-meta-sep">•</span>' +
                    '<span>' + photo.elevation + '</span>';
            }
        }

        function renderSlotInstant(slotIdx, photo) {
            var slot = slots[slotIdx];
            if (!slot || !photo) return;
            slotPhotos[slotIdx] = photo;
            var baseImg = slot.querySelector('.gal-img-base');
            var nextImg = slot.querySelector('.gal-img-next');
            if (baseImg) {
                baseImg.src = photo.image_url;
                baseImg.alt = photo.route_name;
            }
            if (nextImg) {
                nextImg.classList.add('no-anim');
                nextImg.classList.remove('is-visible');
                nextImg.removeAttribute('src');
            }
            setSlotMeta(slot, photo);
        }

        function crossfadeSlot(slotIdx, photo) {
            var slot = slots[slotIdx];
            if (!slot || !photo) return;
            var baseImg = slot.querySelector('.gal-img-base');
            var nextImg = slot.querySelector('.gal-img-next');
            if (!baseImg || !nextImg) {
                renderSlotInstant(slotIdx, photo);
                return;
            }

            // Preload dulu supaya pergantian foto 100% halus tanpa kedip putih.
            var preloader = new Image();
            preloader.onload = function () {
                if (slot.hidden) return;
                slotPhotos[slotIdx] = photo;

                nextImg.classList.add('no-anim');
                nextImg.classList.remove('is-visible');
                nextImg.src = photo.image_url;
                // Paksa reflow sebelum menyalakan animasi fade-in.
                void nextImg.offsetWidth;
                nextImg.classList.remove('no-anim');

                slot.classList.add('is-swapping-meta');
                setTimeout(function () {
                    setSlotMeta(slot, photo);
                    slot.classList.remove('is-swapping-meta');
                }, 280);

                requestAnimationFrame(function () {
                    nextImg.classList.add('is-visible');
                });

                setTimeout(function () {
                    baseImg.src = photo.image_url;
                    baseImg.alt = photo.route_name;
                    nextImg.classList.add('no-anim');
                    nextImg.classList.remove('is-visible');
                }, 920);
            };
            preloader.src = photo.image_url;
        }

        function performRandomSwap() {
            if (reducedMotion || isHoveringBento || (glb && glb.open)) return;
            var visibleCount = Math.min(slots.length, pool.length);
            if (visibleCount < 2 || pool.length < 2) return;

            var displayedIds = slotPhotos.slice(0, visibleCount).map(function (p) { return p ? p.id : null; });
            var hiddenCandidates = pool.filter(function (p) { return displayedIds.indexOf(p.id) === -1; });

            if (hiddenCandidates.length > 0) {
                // Pilih slot acak (hindari slot yang sama berturut-turut) & masukkan foto lain yang belum tampil.
                var slotChoices = [];
                for (var i = 0; i < visibleCount; i++) {
                    if (i !== lastSwappedSlot) slotChoices.push(i);
                }
                var targetSlot = slotChoices[Math.floor(Math.random() * slotChoices.length)];
                var nextPhoto = hiddenCandidates[Math.floor(Math.random() * hiddenCandidates.length)];
                lastSwappedSlot = targetSlot;
                crossfadeSlot(targetSlot, nextPhoto);
            } else {
                // Jika semua foto di filter ini sudah tampil (misal 2–4 foto), tukar posisi 2 slot secara halus.
                var idxA = Math.floor(Math.random() * visibleCount);
                var idxB = (idxA + 1 + Math.floor(Math.random() * (visibleCount - 1))) % visibleCount;
                var photoA = slotPhotos[idxA];
                var photoB = slotPhotos[idxB];
                if (photoA && photoB && photoA.id !== photoB.id) {
                    lastSwappedSlot = idxA;
                    crossfadeSlot(idxA, photoB);
                    crossfadeSlot(idxB, photoA);
                }
            }
        }

        function startRandomRotation() {
            if (randomTimer) clearInterval(randomTimer);
            if (reducedMotion) return;
            randomTimer = setInterval(performRandomSwap, 3800);
        }

        function filterGallery(routeId) {
            activeRoute = routeId;
            pool = routeId === 'all'
                ? allPhotos.slice()
                : allPhotos.filter(function (p) { return String(p.route_id) === String(routeId); });

            filterBtns.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.dataset.route === routeId);
            });

            var visibleCount = Math.min(slots.length, pool.length);
            slotPhotos = [];
            lastSwappedSlot = -1;
            applyBentoLayout(visibleCount);

            for (var i = 0; i < visibleCount; i++) {
                renderSlotInstant(i, pool[i]);
            }
            startRandomRotation();
        }

        function stopSlideshow() {
            if (slideTimer) {
                clearInterval(slideTimer);
                slideTimer = null;
            }
            if (glbPlay) {
                glbPlay.classList.remove('is-playing');
                glbPlay.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg><span>Slideshow</span>';
            }
        }

        function startSlideshow() {
            stopSlideshow();
            if (pool.length < 2) return;
            if (glbPlay) {
                glbPlay.classList.add('is-playing');
                glbPlay.innerHTML = '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14"/><rect x="14" y="5" width="4" height="14"/></svg><span>Jeda</span>';
            }
            slideTimer = setInterval(function () {
                showPhoto((currentPos + 1) % pool.length);
            }, 4000);
        }

        function buildThumbnails() {
            if (!glbThumbs) return;
            glbThumbs.innerHTML = '';
            pool.forEach(function (photo, idx) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'glb-thumb' + (idx === currentPos ? ' is-active' : '');
                btn.setAttribute('aria-label', 'Pilih foto ' + (idx + 1));
                var thumbImg = document.createElement('img');
                thumbImg.src = photo.image_url;
                thumbImg.alt = photo.route_name;
                btn.appendChild(thumbImg);
                btn.addEventListener('click', function () {
                    stopSlideshow();
                    showPhoto(idx);
                });
                glbThumbs.appendChild(btn);
            });
        }

        function showPhoto(pos) {
            if (!pool.length) return;
            currentPos = (pos + pool.length) % pool.length;
            var photo = pool[currentPos];
            glbImg.src = photo.image_url;
            glbImg.alt = photo.route_name;
            glbTitle.textContent = photo.route_name;
            var diffLabel = window.jeTranslateTerm ? window.jeTranslateTerm(photo.difficulty) : photo.difficulty;
            glbSub.textContent = diffLabel + ' • ' + photo.distance + ' • ' + photo.elevation;
            glbCounter.textContent = (currentPos + 1) + ' / ' + pool.length;
            if (glbOpenRoute) {
                glbOpenRoute.dataset.targetRoute = 'route-detail-' + photo.route_id;
            }
            var thumbs = glbThumbs ? glbThumbs.querySelectorAll('.glb-thumb') : [];
            thumbs.forEach(function (t, i) {
                t.classList.toggle('is-active', i === currentPos);
                if (i === currentPos) t.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            });
        }

        function openLightbox(pos, autoPlay) {
            if (!glb || !pool.length) return;
            currentPos = pos;
            buildThumbnails();
            showPhoto(pos);
            glb.showModal();
            if (autoPlay) startSlideshow();
            else stopSlideshow();
        }

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filterGallery(btn.dataset.route);
            });
        });

        slots.forEach(function (slot, idx) {
            slot.addEventListener('click', function () {
                var activePhoto = slotPhotos[idx];
                var poolIdx = activePhoto ? pool.findIndex(function (p) { return p.id === activePhoto.id; }) : 0;
                openLightbox(poolIdx >= 0 ? poolIdx : 0, false);
            });
        });

        if (bentoEl) {
            bentoEl.addEventListener('mouseenter', function () { isHoveringBento = true; });
            bentoEl.addEventListener('mouseleave', function () { isHoveringBento = false; });
        }

        if (startSlideshowBtn) {
            startSlideshowBtn.addEventListener('click', function () {
                openLightbox(0, true);
            });
        }

        if (glbPrev) {
            glbPrev.addEventListener('click', function () {
                stopSlideshow();
                showPhoto(currentPos - 1);
            });
        }
        if (glbNext) {
            glbNext.addEventListener('click', function () {
                stopSlideshow();
                showPhoto(currentPos + 1);
            });
        }
        if (glbPlay) {
            glbPlay.addEventListener('click', function () {
                if (slideTimer) stopSlideshow();
                else startSlideshow();
            });
        }
        if (glbClose) {
            glbClose.addEventListener('click', function () {
                glb.close();
            });
        }
        if (glbOpenRoute) {
            glbOpenRoute.addEventListener('click', function () {
                var targetId = glbOpenRoute.dataset.targetRoute;
                glb.close();
                var routeDialog = targetId ? document.getElementById(targetId) : null;
                if (routeDialog) routeDialog.showModal();
            });
        }
        if (glb) {
            glb.addEventListener('close', stopSlideshow);
            glb.addEventListener('click', function (e) {
                var r = glb.getBoundingClientRect();
                var inside = e.clientY >= r.top && e.clientY <= r.bottom && e.clientX >= r.left && e.clientX <= r.right;
                if (!inside) glb.close();
            });
            glb.addEventListener('keydown', function (e) {
                if (!glb.open) return;
                if (e.key === 'ArrowLeft') { e.preventDefault(); stopSlideshow(); showPhoto(currentPos - 1); }
                else if (e.key === 'ArrowRight') { e.preventDefault(); stopSlideshow(); showPhoto(currentPos + 1); }
            });
        }
        if (glbStage) {
            glbStage.addEventListener('touchstart', function (e) {
                if (e.touches && e.touches.length === 1) touchStartX = e.touches[0].clientX;
            }, { passive: true });
            glbStage.addEventListener('touchend', function (e) {
                if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
                var dx = e.changedTouches[0].clientX - touchStartX;
                touchStartX = null;
                if (Math.abs(dx) > 45) {
                    stopSlideshow();
                    showPhoto(dx < 0 ? currentPos + 1 : currentPos - 1);
                }
            }, { passive: true });
        }

        filterGallery('all');

        window.jeRefreshGalleryLanguage = function () {
            slotPhotos.forEach(function (photo, idx) {
                if (photo && slots[idx]) setSlotMeta(slots[idx], photo);
            });
            if (glb && glb.open && pool[currentPos]) {
                showPhoto(currentPos);
            }
        };
    })();

    (function () {
        // Deteksi otomatis foto potret pada kartu rute supaya tampil utuh (tidak terpotong).
        function syncCoverOrientation(img) {
            var box = img.closest('.route-card-media');
            if (!box || !img.naturalWidth || !img.naturalHeight) return;
            box.classList.toggle('is-portrait', img.naturalHeight > img.naturalWidth);
        }

        document.querySelectorAll('.js-route-cover-img').forEach(function (img) {
            if (img.complete) syncCoverOrientation(img);
            img.addEventListener('load', function () { syncCoverOrientation(img); });
        });
    })();

    (function () {
        // Dark Mode / Light Mode toggle dengan simpanan localStorage.
        var themeBtn = document.getElementById('theme-toggle');

        function applyTheme(theme) {
            var isDark = theme === 'dark';
            if (isDark) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.removeAttribute('data-theme');
            }
            if (themeBtn) {
                themeBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                themeBtn.setAttribute('aria-label', isDark ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode');
            }
        }

        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                try { localStorage.setItem('je_theme', next); } catch (e) {}
            });
        }

        applyTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light');
    })();

    (function () {
        // Switch Bahasa Indonesia (ID) <-> English (EN) secara instan & tersimpan di localStorage.
        var langBtn = document.getElementById('lang-toggle');
        var currentLang = 'id';

        var enKeys = {
            'nav.beranda': 'Home',
            'nav.jadwal': 'Schedule',
            'nav.event-trabas': 'Posters',
            'nav.rute': 'Routes',
            'nav.galeri': 'Gallery',
            'nav.tentang': 'About',
            'nav.kontak': 'Contact',
            'nav.upload': 'Upload Poster',
            'nav.uploadFull': 'Upload Event Poster',

            'hero.eyebrow': 'Trail Ride Schedule & Open Trip Adventure Info',
            'hero.sub': 'Your hub for <strong>trail ride event schedules</strong> across Indonesia and <strong>JavaEnduro open trip adventure</strong> schedules in Malang &amp; Mt. Semeru foothills. Check dates, locations, event posters, and trail routes on one easy-to-browse page.',
            'hero.ctaSchedule': 'View Open Trip Schedule',
            'hero.ctaPosters': 'Trail Event Posters',
            'hero.hl1': 'Updated & verified schedules',
            'hero.hl2': 'Beginner to extreme open trips',
            'hero.hl3': 'Free event poster submission',
            'hero.nextEvent': 'Upcoming Trip',
            'hero.latestEvent': 'Latest Agenda',
            'hero.dateLbl': 'Event Date',
            'hero.locLbl': 'Meeting Point / Location',
            'hero.askWa': 'Ask via WhatsApp',
            'hero.allSchedules': 'All Schedules',

            'guide.1.title': '1. Check Open Trip Schedule',
            'guide.1.desc': 'Browse upcoming JavaEnduro open trips, charity trail rides, and race adventures.',
            'guide.2.title': '2. Find Trail Event Posters',
            'guide.2.desc': 'Filter by category or search by city to view official trail event posters.',
            'guide.3.title': '3. Choose Adventure Routes',
            'guide.3.desc': 'Compare difficulty, distance, and elevation before joining an open trip.',

            'schedule.eyebrow': 'Upcoming Schedule',
            'schedule.title': 'Open Trip & Trail Event Schedule',
            'schedule.desc': 'Pick a category below to quickly view the 5 closest upcoming schedules.',
            'schedule.bookWa': 'Book Open Trip (WA)',
            'schedule.seeAllPosters': 'View All Posters →',
            'schedule.emptyTitle': 'No upcoming events in this category yet',
            'schedule.emptyDesc': 'New schedules will be updated soon. Check the event posters below or message our admin to request a custom open trip date.',
            'schedule.seePosterList': 'Browse Event Posters',
            'schedule.reqOpenTrip': 'Request Open Trip via WA',
            'schedule.seeRoutes': 'Explore Trail Routes',
            'schedule.viewPoster': 'View Poster',
            'schedule.joinWa': 'Register / Ask WA',

            'poster.eyebrow': 'Trail Event Posters',
            'poster.title': 'Nationwide Trail Event Posters',
            'poster.desc': 'Click any poster to zoom in for full details. Submitted by organizers & contributors and verified by admin before publishing.',
            'poster.filterUpcoming': 'Upcoming',
            'poster.filterArchived': 'Archived Posters',
            'poster.searchPlaceholder': 'Search event name, city, province...',
            'poster.emptyTitle': 'No event posters published yet',
            'poster.emptyDesc': 'Be the first organizer or contributor to share a trail event poster here.',
            'poster.uploadNow': 'Upload Poster Now',
            'poster.notFoundTitle': 'No posters found',
            'poster.notFoundDesc': 'No matching posters in this filter. Try a different keyword or select "Upcoming" / "Archived Posters".',
            'poster.bannerTitle': 'Hosting a Trail Ride, Charity Ride, or Race Adventure?',
            'poster.bannerDesc': 'Share your community event poster on JavaEnduro for free so trail riders across Indonesia can easily find it.',
            'poster.bannerCta': 'Register & Upload Poster',

            'route.eyebrow': 'Open Trip Routes & Packages',
            'route.title': 'Choose Your Favorite Trail Destination',
            'route.desc': 'Signature JavaEnduro terrains in Malang & Mt. Semeru foothills — from beginner-friendly trails to extreme tracks. Click any card for route map, teaser video, and photo gallery.',
            'route.viewDetail': 'View Route Details →',
            'route.distanceLbl': 'Distance',
            'route.elevationLbl': 'Elevation',
            'route.bookRouteWa': 'Ask / Book This Route via WhatsApp',
            'route.mapTitle': 'Trail Map',
            'route.videoTitle': 'Teaser Video',
            'route.galleryTitle': 'Photo Gallery',

            'gallery.eyebrow': 'Trail Gallery',
            'gallery.title': 'Latest Trail Documentation',
            'gallery.desc': 'Experience the thrill of JavaEnduro open trip trails. Filter by route or click any photo for fullscreen view & slideshow.',
            'gallery.playSlideshow': 'Play Slideshow',
            'gallery.emptyTitle': 'No trail photos yet',
            'gallery.emptyDesc': 'Upload trail documentation photos from the route editor in the admin panel.',
            'gallery.allRoutes': 'All Routes',
            'gallery.expand': 'Expand',
            'gallery.socialTitle': 'Want to see more trail videos & ride moments?',
            'gallery.socialDesc': 'Follow JavaEnduro riders every weekend on our official Instagram & TikTok.',

            'about.eyebrow': 'About JavaEnduro',
            'contact.eyebrow': 'Basecamp & Contact',
            'contact.title': 'Contact JavaEnduro',
            'contact.desc': 'Want to join an open trip, check trail conditions, or collaborate on a trail event? Reach us through our official channels.',
            'contact.openMaps': 'Open in Google Maps →',
            'footer.loc': 'Poncokusumo Basecamp, Malang, East Java',

            'common.all': 'All',
            'common.photos': 'Photos'
        };

        var enTextMap = {
            'KM jalur terpetakan': 'KM mapped trails',
            'Rider aktif': 'Active riders',
            'Event / tahun': 'Events / year',
            'Gunung dijelajahi': 'Mountains explored',
            'Pemula': 'Beginner',
            'Menengah': 'Intermediate',
            'Ekstrem': 'Extreme',
            'Akan Datang': 'Upcoming',
            'Selesai': 'Completed',
            'Baksos': 'Charity Ride',
            'Jadwal event open trabas by Javaenduro.': 'Official open trip trail adventure schedules hosted by JavaEnduro.',
            'Jadwal Trabas Baksos Adventure seperti pembangunan masjid atau donasi pada hal tertentu.': 'Charity trail adventure rides supporting mosque construction and community donations.',
            'Jadwal Race atau event Adventure MAT, Hiu Selatan, KWB, atau event yang tidak berhubungan dengan donasi.': 'Enduro race and adventure trail events such as MAT, Hiu Selatan, KWB, and non-charity rallies.',
            'Solidaritas Konvoi': 'Convoy Solidarity',
            'Safety Riding': 'Safety Riding',
            'Leave No Trace': 'Leave No Trace',
            'Regenerasi Rider': 'Rider Regeneration',
            'JavaEnduro lahir dari kebiasaan sekelompok rider Malang yang lebih sering pulang berlumpur daripada berdebu. Kami memetakan jalur yang tidak ada di GPS mana pun — dari kaki Semeru sampai hutan pinus Cangar.':
                'JavaEnduro was born from a crew of Malang trail riders who come home covered in mud more often than dust. We map off-grid trails you will never find on any GPS — from the foothills of Mt. Semeru to the pine forests of Cangar.',
            'Kami bukan komunitas balap. Kami komunitas yang mengukur perjalanan dari seberapa jujur medannya, bukan seberapa cepat sampainya. Setiap member wajib bawa pulang sampahnya sendiri — trek yang kami rawat hari ini yang akan kami trabas lagi tahun depan.':
                'We are not a racing club. We measure every ride by how honest the terrain is, not how fast we finish. Every rider packs out their own trash — the trails we care for today are the ones we will ride again next year.',
            'Siapa bilang Semeru cuma bisa dinikmati dengan jalan kaki sampai puncak?':
                'Who says Mt. Semeru can only be enjoyed by hiking to the summit?',
            'Bromo bukan cuma soal lautan pasir yang difoto dari atas jeep.':
                'Mt. Bromo is more than just a sea of sand photographed from a tourist jeep.'
        };

        function normalizeText(str) {
            return String(str || '').replace(/\r\n/g, '\n').trim();
        }

        function translateDynamicText(original) {
            var clean = normalizeText(original);
            if (enTextMap[clean]) return enTextMap[clean];

            if (clean.indexOf('Siapa bilang Semeru cuma bisa dinikmati') === 0) {
                return "Who says Mt. Semeru can only be enjoyed by hiking to the summit? Along its foothills, experience a different thrill — opening the throttle on trails built for flow and speed, dominated by dirt and volcanic sand.\n\nAlong the way, you'll cross rivers, weave through cool pine forests, and hit motocross-style jumps that keep your adrenaline pumping from start to finish.\n\nNeed a breather? Stop by Kampung 6 or Semeru Wajak Pine Forest for a relaxed coffee before hitting the trail again. At the finish in Pendopo Purbakala or Candi Jawar, Mt. Semeru stands tall in the distance — making every mile worth it.";
            }
            if (clean.indexOf('Bromo bukan cuma soal lautan pasir') === 0) {
                return "Mt. Bromo is more than just a sea of sand photographed from a tourist jeep. With JAVAENDURO, we take you deeper — carving across savannas, conquering volcanic sand, and riding mountain slopes untouched by regular vehicles.\n\nOur route leads you to hidden gems: Jurang Samad savanna with its rest cabin, the sand flats and springs of Widodaren, Puncaksari flower hills, and the summit of Hargowulan — blending scenic cruising with steep climbs and sand jumps.\n\nAll trails are exclusive for dirt bikes, away from regular jeep traffic. If you're looking for a more personal and thrilling way to experience Bromo, JAVAENDURO is ready to guide you.";
            }
            return original;
        }

        window.jeTranslateTerm = function (term) {
            if (currentLang === 'en' && enTextMap[term]) return enTextMap[term];
            return term;
        };

        function applyLanguage(lang) {
            currentLang = lang === 'en' ? 'en' : 'id';
            document.documentElement.setAttribute('lang', currentLang);
            document.title = currentLang === 'en'
                ? 'JavaEnduro — Trail Ride Schedule & Open Trip Adventure Info'
                : 'JavaEnduro — Info Jadwal Trabas & Open Trip Trabas Adventure';

            document.querySelectorAll('[data-i18n]').forEach(function (el) {
                if (el.dataset.origText === undefined) el.dataset.origText = el.textContent;
                var key = el.dataset.i18n;
                el.textContent = (currentLang === 'en' && enKeys[key]) ? enKeys[key] : el.dataset.origText;
            });

            document.querySelectorAll('[data-i18n-html]').forEach(function (el) {
                if (el.dataset.origHtml === undefined) el.dataset.origHtml = el.innerHTML;
                var key = el.dataset.i18nHtml;
                el.innerHTML = (currentLang === 'en' && enKeys[key]) ? enKeys[key] : el.dataset.origHtml;
            });

            document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
                if (el.dataset.origPlaceholder === undefined) el.dataset.origPlaceholder = el.getAttribute('placeholder') || '';
                var key = el.dataset.i18nPlaceholder;
                el.setAttribute('placeholder', (currentLang === 'en' && enKeys[key]) ? enKeys[key] : el.dataset.origPlaceholder);
            });

            document.querySelectorAll('[data-i18n-text]').forEach(function (el) {
                if (el.dataset.origText === undefined) el.dataset.origText = el.textContent;
                el.textContent = currentLang === 'en' ? translateDynamicText(el.dataset.origText) : el.dataset.origText;
            });

            if (langBtn) {
                langBtn.querySelectorAll('[data-lang-opt]').forEach(function (opt) {
                    opt.classList.toggle('is-active', opt.dataset.langOpt === currentLang);
                });
            }

            if (window.jeRefreshGalleryLanguage) {
                window.jeRefreshGalleryLanguage();
            }
        }

        if (langBtn) {
            langBtn.addEventListener('click', function () {
                var next = currentLang === 'id' ? 'en' : 'id';
                applyLanguage(next);
                try { localStorage.setItem('je_lang', next); } catch (e) {}
            });
        }

        try {
            var savedLang = localStorage.getItem('je_lang');
            if (savedLang === 'en') applyLanguage('en');
        } catch (e) {}
    })();
</script>
</body>
</html>
