@extends('admin.layout')

@section('title', $route->exists ? 'Edit Rute' : 'Tambah Rute')

@section('content')
    <div class="admin-topbar">
        <div>
            <h1>{{ $route->exists ? 'Edit Rute' : 'Tambah Rute' }}</h1>
            <p>{{ $route->exists ? $route->name : 'Isi detail jalur baru.' }}</p>
        </div>
    </div>

    <form method="POST"
          action="{{ $route->exists ? route('admin.routes.update', $route) : route('admin.routes.store') }}"
          class="admin-form js-heic-upload-form" enctype="multipart/form-data">
        @csrf
        @if ($route->exists) @method('PUT') @endif

        <div class="admin-field">
            <label for="name">Nama Rute</label>
            <input type="text" id="name" name="name" value="{{ old('name', $route->name) }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="admin-field">
            <label for="difficulty">Level Kesulitan</label>
            <select id="difficulty" name="difficulty" required>
                @foreach (\App\Models\TrailRoute::DIFFICULTIES as $option)
                    <option value="{{ $option }}" @selected(old('difficulty', $route->difficulty) === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>

        <div class="admin-field">
            <label for="icon">Ikon</label>
            <select id="icon" name="icon" required>
                @foreach (\App\Models\TrailRoute::ICONS as $option)
                    <option value="{{ $option }}" @selected(old('icon', $route->icon) === $option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
            <span class="hint">Ikon garis yang tampil di kartu rute.</span>
        </div>

        <div class="admin-field">
            <label for="distance">Jarak</label>
            <input type="text" id="distance" name="distance" value="{{ old('distance', $route->distance) }}" placeholder="mis. 20 KM" required>
        </div>

        <div class="admin-field">
            <label for="elevation">Elevasi / Info Tambahan</label>
            <input type="text" id="elevation" name="elevation" value="{{ old('elevation', $route->elevation) }}" placeholder="mis. 2.100 MDPL" required>
        </div>

        <div class="admin-field">
            <label for="description">Deskripsi Trek</label>
            <textarea id="description" name="description" required>{{ old('description', $route->description) }}</textarea>
            <span class="hint">Ditampilkan di kartu rute dan di halaman detail waktu rute ini diklik.</span>
        </div>

        <div class="admin-field">
            <label for="map_image">Gambar Peta Jalur</label>
            @if ($route->map_image_url)
                <img src="{{ $route->map_image_url }}" alt="Peta saat ini" style="width:200px; aspect-ratio:4/3; object-fit:cover; border:1px solid var(--line);">
                <label style="display:flex; align-items:center; gap:0.5rem; font-family:var(--font-body); text-transform:none; letter-spacing:0; color:var(--ink-soft); font-size:0.88rem;">
                    <input type="checkbox" name="remove_map_image" value="1" style="width:auto;"> Hapus gambar peta ini
                </label>
            @endif
            <input type="file" id="map_image" name="map_image" accept="image/*,.heic,.heif">
            <span class="hint">JPG/PNG/WebP/HEIC, maks 12MB. Format HEIC otomatis dikonversi ke JPG. Tampil di halaman detail rute.</span>
            @error('map_image') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        @php
            $teaserSource = old('teaser_video_source', $route->teaser_youtube_url ? 'youtube' : ($route->teaser_video_path ? 'upload' : 'upload'));
        @endphp
        <div class="admin-field">
            <label>Video Teaser Jalur</label>
            <div style="display:flex; gap:1.2rem; margin-bottom:0.4rem;">
                <label style="display:flex; align-items:center; gap:0.4rem; font-family:var(--font-body); text-transform:none; letter-spacing:0; color:var(--ink-soft); font-size:0.9rem;">
                    <input type="radio" name="teaser_video_source" value="upload" class="js-teaser-source" style="width:auto;" @checked($teaserSource === 'upload')> Upload File
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-family:var(--font-body); text-transform:none; letter-spacing:0; color:var(--ink-soft); font-size:0.9rem;">
                    <input type="radio" name="teaser_video_source" value="youtube" class="js-teaser-source" style="width:auto;" @checked($teaserSource === 'youtube')> Link YouTube
                </label>
                <label style="display:flex; align-items:center; gap:0.4rem; font-family:var(--font-body); text-transform:none; letter-spacing:0; color:var(--ink-soft); font-size:0.9rem;">
                    <input type="radio" name="teaser_video_source" value="none" class="js-teaser-source" style="width:auto;" @checked($teaserSource === 'none')> Tidak ada
                </label>
            </div>

            <div class="js-teaser-panel" data-source="upload" style="{{ $teaserSource === 'upload' ? '' : 'display:none;' }}">
                @if ($route->teaser_video_url)
                    <video src="{{ $route->teaser_video_url }}" controls style="width:280px; aspect-ratio:16/9; border:1px solid var(--line); margin-bottom:0.6rem;"></video>
                @endif
                <input type="file" id="teaser_video" name="teaser_video" accept="video/mp4,video/webm,video/quicktime">
                <span class="hint">MP4/WebM/MOV, maks 40MB. {{ $route->teaser_video_url ? 'Kosongkan untuk tetap pakai video yang sekarang.' : '' }}</span>
                @error('teaser_video') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="js-teaser-panel" data-source="youtube" style="{{ $teaserSource === 'youtube' ? '' : 'display:none;' }}">
                <input type="url" id="teaser_youtube_url" name="teaser_youtube_url" value="{{ old('teaser_youtube_url', $route->teaser_youtube_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                <span class="hint">Tempel link video YouTube — bisa format watch, youtu.be, atau shorts.</span>
                @error('teaser_youtube_url') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <p class="hint">Tampil di halaman detail rute. Ganti sumber otomatis menghapus video dari sumber sebelumnya.</p>
        </div>

        <script>
            document.querySelectorAll('.js-teaser-source').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    document.querySelectorAll('.js-teaser-panel').forEach(function (panel) {
                        panel.style.display = panel.dataset.source === radio.value ? '' : 'none';
                    });
                });
            });
        </script>

        <div class="admin-field">
            <label for="sort_order">Urutan Tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $route->sort_order ?? 0) }}">
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="btn btn-solid" style="border:none; cursor:pointer;">Simpan</button>
            <a href="{{ route('admin.routes.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>

    @if ($route->exists)
        <div class="admin-topbar" style="margin-top:2.5rem;">
            <div>
                <h1 style="font-size:1.5rem;">Galeri Foto</h1>
                <p>Foto pertama otomatis menjadi <strong>Foto Utama (Cover)</strong> rute, sedangkan foto lainnya menjadi <strong>Foto Secondary</strong> di galeri &amp; detail rute.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.routes.photos.store', $route) }}" class="admin-form js-heic-upload-form" enctype="multipart/form-data" style="margin-bottom:1.5rem;">
            @csrf
            <div class="admin-field">
                <label for="photos">Tambah Foto</label>
                <input type="file" id="photos" name="photos[]" accept="image/*,.heic,.heif" multiple required>
                <span class="hint">Bisa pilih beberapa foto sekaligus. Mendukung JPG, PNG, WebP, dan HEIC/HEIF (iPhone — otomatis dikonversi ke JPG sebelum diunggah), maks 12MB per foto.</span>
                @error('photos') <span class="field-error">{{ $message }}</span> @enderror
                @error('photos.*') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <div class="admin-form-actions">
                <button type="submit" class="btn btn-solid btn-sm js-heic-submit" style="cursor:pointer;">Unggah Foto</button>
            </div>
        </form>

        @if ($route->photos->isEmpty())
            <p style="color:var(--ink-faint); font-size:0.9rem;">Belum ada foto galeri.</p>
        @else
            <div class="photo-sort-bar">
                <span>Geser kartu foto untuk mengatur urutan <strong>Foto Utama</strong> &amp; <strong>Secondary</strong> (tersimpan otomatis).</span>
                <span class="photo-sort-status" id="photo-sort-status">Urutan aktif</span>
            </div>

            <div class="photo-sort-grid"
                 id="route-photo-grid"
                 data-reorder-url="{{ route('admin.routes.photos.reorder', $route) }}"
                 data-csrf="{{ csrf_token() }}">
                @foreach ($route->photos as $photo)
                    <div class="photo-sort-card js-photo-card {{ $loop->first ? 'is-primary' : '' }}"
                         draggable="true"
                         data-photo-id="{{ $photo->id }}">
                        <div class="photo-sort-thumb">
                            <span class="photo-role-badge js-photo-badge">
                                {{ $loop->first ? '★ Foto Utama' : 'Secondary #' . $loop->iteration }}
                            </span>
                            <img src="{{ $photo->image_url }}" alt="Foto rute {{ $route->name }}" loading="lazy">
                            <form method="POST" action="{{ route('admin.routes.photos.destroy', [$route, $photo]) }}" onsubmit="return confirm('Hapus foto ini?');" class="photo-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="photo-delete-btn" title="Hapus foto" aria-label="Hapus foto">✕</button>
                            </form>
                        </div>
                        <div class="photo-sort-controls">
                            <span class="photo-drag-hint" title="Tahan &amp; geser kartu">⋮⋮ Geser</span>
                            <div class="photo-move-btns">
                                <button type="button" class="photo-mini-btn photo-make-primary js-make-primary" title="Jadikan Foto Utama">★ Utama</button>
                                <button type="button" class="photo-mini-btn js-move-left" title="Geser ke kiri" aria-label="Geser ke kiri">←</button>
                                <button type="button" class="photo-mini-btn js-move-right" title="Geser ke kanan" aria-label="Geser ke kanan">→</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <script>
                (function () {
                    var grid = document.getElementById('route-photo-grid');
                    var statusEl = document.getElementById('photo-sort-status');
                    if (!grid) return;

                    var reorderUrl = grid.dataset.reorderUrl;
                    var csrfToken = grid.dataset.csrf;
                    var draggedCard = null;

                    function setStatus(text, cls) {
                        if (!statusEl) return;
                        statusEl.textContent = text;
                        statusEl.className = 'photo-sort-status' + (cls ? ' ' + cls : '');
                    }

                    function refreshBadges() {
                        var cards = Array.prototype.slice.call(grid.querySelectorAll('.js-photo-card'));
                        cards.forEach(function (card, idx) {
                            var isFirst = idx === 0;
                            card.classList.toggle('is-primary', isFirst);
                            var badge = card.querySelector('.js-photo-badge');
                            if (badge) {
                                badge.textContent = isFirst ? '★ Foto Utama' : 'Secondary #' + (idx + 1);
                            }
                            var leftBtn = card.querySelector('.js-move-left');
                            var rightBtn = card.querySelector('.js-move-right');
                            if (leftBtn) leftBtn.disabled = idx === 0;
                            if (rightBtn) rightBtn.disabled = idx === cards.length - 1;
                        });
                    }

                    function persistOrder() {
                        var order = Array.prototype.slice.call(grid.querySelectorAll('.js-photo-card'))
                            .map(function (card) { return parseInt(card.dataset.photoId, 10); });

                        setStatus('Menyimpan urutan...', 'is-saving');

                        fetch(reorderUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ order: order })
                        })
                        .then(function (res) {
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            return res.json();
                        })
                        .then(function () {
                            setStatus('Urutan tersimpan ✓', 'is-saved');
                        })
                        .catch(function () {
                            setStatus('Gagal menyimpan urutan', 'is-error');
                        });
                    }

                    grid.addEventListener('dragstart', function (e) {
                        var card = e.target.closest('.js-photo-card');
                        if (!card) return;
                        draggedCard = card;
                        card.classList.add('is-dragging');
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', card.dataset.photoId);
                    });

                    grid.addEventListener('dragend', function () {
                        if (draggedCard) draggedCard.classList.remove('is-dragging');
                        draggedCard = null;
                        grid.querySelectorAll('.is-drag-over').forEach(function (el) {
                            el.classList.remove('is-drag-over');
                        });
                    });

                    grid.addEventListener('dragover', function (e) {
                        e.preventDefault();
                        if (!draggedCard) return;
                        var targetCard = e.target.closest('.js-photo-card');
                        if (!targetCard || targetCard === draggedCard) return;

                        grid.querySelectorAll('.is-drag-over').forEach(function (el) {
                            if (el !== targetCard) el.classList.remove('is-drag-over');
                        });
                        targetCard.classList.add('is-drag-over');
                    });

                    grid.addEventListener('drop', function (e) {
                        e.preventDefault();
                        if (!draggedCard) return;
                        var targetCard = e.target.closest('.js-photo-card');
                        if (!targetCard || targetCard === draggedCard) return;

                        var cards = Array.prototype.slice.call(grid.querySelectorAll('.js-photo-card'));
                        var draggedIdx = cards.indexOf(draggedCard);
                        var targetIdx = cards.indexOf(targetCard);

                        if (draggedIdx < targetIdx) {
                            grid.insertBefore(draggedCard, targetCard.nextSibling);
                        } else {
                            grid.insertBefore(draggedCard, targetCard);
                        }

                        targetCard.classList.remove('is-drag-over');
                        refreshBadges();
                        persistOrder();
                    });

                    grid.addEventListener('click', function (e) {
                        var card = e.target.closest('.js-photo-card');
                        if (!card) return;

                        if (e.target.closest('.js-make-primary')) {
                            if (card.previousElementSibling) {
                                grid.insertBefore(card, grid.firstElementChild);
                                refreshBadges();
                                persistOrder();
                            }
                        } else if (e.target.closest('.js-move-left')) {
                            if (card.previousElementSibling) {
                                grid.insertBefore(card, card.previousElementSibling);
                                refreshBadges();
                                persistOrder();
                            }
                        } else if (e.target.closest('.js-move-right')) {
                            if (card.nextElementSibling) {
                                grid.insertBefore(card.nextElementSibling, card);
                                refreshBadges();
                                persistOrder();
                            }
                        }
                    });

                    refreshBadges();
                })();
            </script>
        @endif
    @endif

    <script>
        (function () {
            // Konversi otomatis file .heic/.heif ke .jpg langsung di browser sebelum dikirim ke server,
            // supaya upload HEIC selalu berhasil di VPS Linux meski belum terpasang libheif/ImageMagick.
            var forms = document.querySelectorAll('.js-heic-upload-form');
            if (!forms.length || typeof DataTransfer === 'undefined') return;

            var heicLibPromise = null;
            function loadHeic2Any() {
                if (window.heic2any) return Promise.resolve(window.heic2any);
                if (heicLibPromise) return heicLibPromise;
                heicLibPromise = new Promise(function (resolve, reject) {
                    var s = document.createElement('script');
                    s.src = 'https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js';
                    s.onload = function () {
                        if (window.heic2any) resolve(window.heic2any);
                        else reject(new Error('heic2any unavailable'));
                    };
                    s.onerror = reject;
                    document.head.appendChild(s);
                });
                return heicLibPromise;
            }

            function isHeicFile(file) {
                return /\.(heic|heif)$/i.test(file.name || '') || /heic|heif/i.test(file.type || '');
            }

            forms.forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.heicConverted === '1') return;

                    var fileInputs = Array.prototype.slice.call(form.querySelectorAll('input[type="file"]'));
                    var hasHeic = fileInputs.some(function (input) {
                        return Array.prototype.slice.call(input.files || []).some(isHeicFile);
                    });

                    if (!hasHeic) return;

                    e.preventDefault();
                    var submitBtn = form.querySelector('button[type="submit"]');
                    var origLabel = submitBtn ? submitBtn.textContent : '';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Mengonversi HEIC ke JPG...';
                    }

                    loadHeic2Any()
                        .then(function (heic2any) {
                            return Promise.all(fileInputs.map(function (input) {
                                var files = Array.prototype.slice.call(input.files || []);
                                if (!files.some(isHeicFile)) return Promise.resolve();

                                return Promise.all(files.map(function (file) {
                                    if (!isHeicFile(file)) return Promise.resolve(file);
                                    return heic2any({ blob: file, toType: 'image/jpeg', quality: 0.88 })
                                        .then(function (result) {
                                            var blob = Array.isArray(result) ? result[0] : result;
                                            var jpgName = (file.name || 'photo.heic').replace(/\.(heic|heif)$/i, '.jpg');
                                            return new File([blob], jpgName, { type: 'image/jpeg', lastModified: Date.now() });
                                        });
                                })).then(function (convertedFiles) {
                                    var dt = new DataTransfer();
                                    convertedFiles.forEach(function (f) { dt.items.add(f); });
                                    input.files = dt.files;
                                });
                            }));
                        })
                        .then(function () {
                            form.dataset.heicConverted = '1';
                            if (submitBtn) submitBtn.textContent = 'Mengunggah...';
                            form.submit();
                        })
                        .catch(function () {
                            // Jika browser offline / gagal konversi klien, tetap kirim agar ditangani konverter server.
                            form.dataset.heicConverted = '1';
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.textContent = origLabel;
                            }
                            form.submit();
                        });
                });
            });
        })();
    </script>
@endsection
