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
          class="admin-form js-heic-upload-form"
          data-server-heic-converter="{{ \App\Support\ImageUpload::hasServerConverter() ? '1' : '0' }}"
          enctype="multipart/form-data">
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
            <span class="field-error js-heic-error" style="display:none;"></span>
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

        <form method="POST"
              action="{{ route('admin.routes.photos.store', $route) }}"
              class="admin-form js-heic-upload-form"
              data-server-heic-converter="{{ \App\Support\ImageUpload::hasServerConverter() ? '1' : '0' }}"
              enctype="multipart/form-data"
              style="margin-bottom:1.5rem;">
            @csrf
            <div class="admin-field">
                <label for="photos">Tambah Foto</label>
                <input type="file" id="photos" name="photos[]" accept="image/*,.heic,.heif" multiple required>
                <span class="hint">Bisa pilih beberapa foto sekaligus. Mendukung JPG, PNG, WebP, dan HEIC/HEIF (iPhone — otomatis dikonversi ke JPG sebelum diunggah), maks 12MB per foto.</span>
                <span class="field-error js-heic-error" style="display:none;"></span>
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
                         data-photo-id="{{ $photo->id }}"
                         data-convert-url="{{ \Illuminate\Support\Facades\Route::has('admin.routes.photos.convert') ? route('admin.routes.photos.convert', [$route, $photo]) : '' }}"
                         data-is-heic="{{ preg_match('/\.(heic|heif)$/i', (string) $photo->image_path) ? '1' : '0' }}">
                        <div class="photo-sort-thumb">
                            <span class="photo-role-badge js-photo-badge">
                                {{ $loop->first ? '★ Foto Utama' : 'Secondary #' . $loop->iteration }}
                            </span>
                            <img src="{{ $photo->image_url }}" alt="Foto rute {{ $route->name }}" class="js-route-photo-img">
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
            // Konversi otomatis file .heic/.heif (termasuk iOS 17/18/19) ke .jpg langsung di browser
            // menggunakan heic-to (libheif terbaru) dengan fallback heic2any, serta perbaikan otomatis
            // untuk foto HEIC lama yang terlanjur tersimpan dan tampil pecah di galeri.
            var HEIC_BRANDS = ['heic', 'heix', 'hevc', 'hevx', 'heim', 'heis', 'hevm', 'hevs', 'mif1', 'msf1'];
            var scriptPromises = {};

            function loadScript(url) {
                if (scriptPromises[url]) return scriptPromises[url];
                scriptPromises[url] = new Promise(function (resolve, reject) {
                    var s = document.createElement('script');
                    s.src = url;
                    s.async = true;
                    s.onload = function () { resolve(); };
                    s.onerror = function () {
                        delete scriptPromises[url];
                        reject(new Error('Gagal memuat ' + url));
                    };
                    document.head.appendChild(s);
                });
                return scriptPromises[url];
            }

            function getHeicToApi() {
                var g = window.HeicTo || window.heicTo;
                if (!g) return null;
                if (typeof g === 'function') return { heicTo: g };
                if (typeof g.heicTo === 'function') return g;
                if (g.default && typeof g.default.heicTo === 'function') return g.default;
                return null;
            }

            function loadHeicTo() {
                var existing = getHeicToApi();
                if (existing) return Promise.resolve(existing);

                return loadScript('https://cdn.jsdelivr.net/npm/heic-to@1.6.7/dist/iife/heic-to.js')
                    .catch(function () {
                        return loadScript('https://unpkg.com/heic-to@1.6.7/dist/iife/heic-to.js');
                    })
                    .then(function () {
                        var api = getHeicToApi();
                        if (!api) throw new Error('heic-to tidak tersedia');
                        return api;
                    });
            }

            function loadHeic2Any() {
                if (window.heic2any) return Promise.resolve(window.heic2any);
                return loadScript('https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js')
                    .then(function () {
                        if (!window.heic2any) throw new Error('heic2any tidak tersedia');
                        return window.heic2any;
                    });
            }

            function readBlobHeader(blob) {
                var slice = blob.slice(0, 32);
                if (typeof slice.arrayBuffer === 'function') {
                    return slice.arrayBuffer();
                }
                return new Promise(function (resolve, reject) {
                    var reader = new FileReader();
                    reader.onload = function () { resolve(reader.result); };
                    reader.onerror = reject;
                    reader.readAsArrayBuffer(slice);
                });
            }

            function inspectHeader(buffer) {
                var bytes = new Uint8Array(buffer || 0);
                var result = { isHeic: false, isStandardImage: false };
                if (bytes.length < 12) return result;

                // JPEG (FF D8 FF), PNG (89 50 4E 47), GIF (47 49 46), WebP (RIFF....WEBP)
                if ((bytes[0] === 0xFF && bytes[1] === 0xD8 && bytes[2] === 0xFF)
                    || (bytes[0] === 0x89 && bytes[1] === 0x50 && bytes[2] === 0x4E && bytes[3] === 0x47)
                    || (bytes[0] === 0x47 && bytes[1] === 0x49 && bytes[2] === 0x46)) {
                    result.isStandardImage = true;
                    return result;
                }

                var ascii = function (start, len) {
                    var out = '';
                    for (var i = start; i < start + len && i < bytes.length; i++) {
                        out += String.fromCharCode(bytes[i]);
                    }
                    return out;
                };

                if (ascii(0, 4) === 'RIFF' && ascii(8, 4) === 'WEBP') {
                    result.isStandardImage = true;
                    return result;
                }

                if (ascii(4, 4) === 'ftyp') {
                    var major = ascii(8, 4).toLowerCase();
                    if (HEIC_BRANDS.indexOf(major) !== -1) {
                        result.isHeic = true;
                        return result;
                    }
                    for (var offset = 16; offset + 4 <= bytes.length; offset += 4) {
                        if (HEIC_BRANDS.indexOf(ascii(offset, 4).toLowerCase()) !== -1) {
                            result.isHeic = true;
                            return result;
                        }
                    }
                }

                return result;
            }

            function detectHeic(fileOrBlob) {
                var nameIsHeic = /\.(heic|heif)$/i.test(fileOrBlob.name || '');
                var typeIsHeic = /heic|heif/i.test(fileOrBlob.type || '');

                return readBlobHeader(fileOrBlob)
                    .then(function (buf) {
                        var info = inspectHeader(buf);
                        if (info.isHeic) return { needsConvert: true, alreadyStandard: false };
                        if (info.isStandardImage) return { needsConvert: false, alreadyStandard: nameIsHeic || typeIsHeic };
                        return { needsConvert: nameIsHeic || typeIsHeic, alreadyStandard: false };
                    })
                    .catch(function () {
                        return { needsConvert: nameIsHeic || typeIsHeic, alreadyStandard: false };
                    });
            }

            function optimizeJpegBlob(blob) {
                // Kecilkan otomatis jika resolusi > 2048px agar upload cepat & aman dari batas server.
                return new Promise(function (resolve) {
                    var url = URL.createObjectURL(blob);
                    var img = new Image();
                    img.onload = function () {
                        URL.revokeObjectURL(url);
                        var maxDim = 2048;
                        if (img.naturalWidth <= maxDim && img.naturalHeight <= maxDim && blob.size <= 6 * 1024 * 1024) {
                            resolve(blob);
                            return;
                        }
                        var scale = Math.min(1, maxDim / Math.max(img.naturalWidth, img.naturalHeight));
                        var canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(img.naturalWidth * scale));
                        canvas.height = Math.max(1, Math.round(img.naturalHeight * scale));
                        var ctx = canvas.getContext('2d');
                        if (!ctx) {
                            resolve(blob);
                            return;
                        }
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        canvas.toBlob(function (out) {
                            resolve(out || blob);
                        }, 'image/jpeg', 0.86);
                    };
                    img.onerror = function () {
                        URL.revokeObjectURL(url);
                        resolve(blob);
                    };
                    img.src = url;
                });
            }

            function convertHeicBlobToJpeg(blob) {
                return loadHeicTo()
                    .then(function (api) {
                        return api.heicTo({
                            blob: blob,
                            type: 'image/jpeg',
                            quality: 0.88
                        });
                    })
                    .catch(function () {
                        return loadHeic2Any().then(function (heic2any) {
                            return heic2any({
                                blob: blob,
                                toType: 'image/jpeg',
                                quality: 0.88
                            }).then(function (res) {
                                return Array.isArray(res) ? res[0] : res;
                            });
                        });
                    })
                    .then(function (jpegBlob) {
                        if (!jpegBlob || jpegBlob.size === 0) {
                            throw new Error('Hasil konversi kosong');
                        }
                        return optimizeJpegBlob(jpegBlob);
                    });
            }

            function toJpgFilename(originalName) {
                var base = (originalName || 'photo').replace(/\.[^.]+$/, '');
                return (base || 'photo') + '.jpg';
            }

            // 1. Konversi otomatis pada form upload foto & peta jalur.
            var forms = document.querySelectorAll('.js-heic-upload-form');
            if (forms.length && typeof DataTransfer !== 'undefined') {
                forms.forEach(function (form) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.heicChecked === '1') return;

                        var fileInputs = Array.prototype.slice.call(form.querySelectorAll('input[type="file"]'))
                            .filter(function (input) {
                                var accept = (input.getAttribute('accept') || '').toLowerCase();
                                return input.files && input.files.length > 0 && (!accept || accept.indexOf('image') !== -1 || accept.indexOf('heic') !== -1);
                            });

                        if (!fileInputs.length) return;

                        e.preventDefault();
                        var submitBtn = form.querySelector('button[type="submit"]');
                        var errorBox = form.querySelector('.js-heic-error');
                        var origLabel = submitBtn ? submitBtn.textContent : '';
                        if (errorBox) {
                            errorBox.style.display = 'none';
                            errorBox.textContent = '';
                        }

                        var serverHasConverter = form.dataset.serverHeicConverter === '1';

                        Promise.all(fileInputs.map(function (input) {
                            var files = Array.prototype.slice.call(input.files || []);
                            return Promise.all(files.map(function (file) {
                                return detectHeic(file).then(function (det) {
                                    return { file: file, det: det };
                                });
                            })).then(function (entries) {
                                return { input: input, entries: entries };
                            });
                        })).then(function (groups) {
                            var totalToConvert = 0;
                            var anyChanged = false;
                            groups.forEach(function (g) {
                                g.entries.forEach(function (entry) {
                                    if (entry.det.needsConvert) totalToConvert++;
                                    if (entry.det.needsConvert || entry.det.alreadyStandard) anyChanged = true;
                                });
                            });

                            if (!anyChanged) {
                                form.dataset.heicChecked = '1';
                                form.submit();
                                return;
                            }

                            if (submitBtn) {
                                submitBtn.disabled = true;
                                submitBtn.textContent = totalToConvert > 0
                                    ? 'Mengonversi HEIC ke JPG (0/' + totalToConvert + ')...'
                                    : 'Menyiapkan foto...';
                            }

                            var doneCount = 0;
                            var chain = Promise.resolve();

                            groups.forEach(function (g) {
                                var convertedFiles = [];
                                g.entries.forEach(function (entry) {
                                    chain = chain.then(function () {
                                        if (entry.det.alreadyStandard) {
                                            convertedFiles.push(new File([entry.file], toJpgFilename(entry.file.name), {
                                                type: 'image/jpeg',
                                                lastModified: Date.now()
                                            }));
                                            return;
                                        }
                                        if (!entry.det.needsConvert) {
                                            convertedFiles.push(entry.file);
                                            return;
                                        }
                                        return convertHeicBlobToJpeg(entry.file).then(function (jpgBlob) {
                                            doneCount++;
                                            if (submitBtn) {
                                                submitBtn.textContent = 'Mengonversi HEIC ke JPG (' + doneCount + '/' + totalToConvert + ')...';
                                            }
                                            convertedFiles.push(new File([jpgBlob], toJpgFilename(entry.file.name), {
                                                type: 'image/jpeg',
                                                lastModified: Date.now()
                                            }));
                                        });
                                    });
                                });

                                chain = chain.then(function () {
                                    var dt = new DataTransfer();
                                    convertedFiles.forEach(function (f) { dt.items.add(f); });
                                    g.input.files = dt.files;
                                });
                            });

                            return chain.then(function () {
                                form.dataset.heicChecked = '1';
                                if (submitBtn) submitBtn.textContent = 'Mengunggah...';
                                form.submit();
                            });
                        }).catch(function (err) {
                            if (serverHasConverter) {
                                form.dataset.heicChecked = '1';
                                if (submitBtn) submitBtn.textContent = 'Mengunggah...';
                                form.submit();
                                return;
                            }

                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.textContent = origLabel;
                            }
                            var msg = 'Gagal mengonversi foto HEIC di browser (' + (err && err.message ? err.message : 'format tidak didukung') + '). Pastikan koneksi internet aktif lalu coba unggah ulang, atau ubah foto ke JPG terlebih dahulu.';
                            if (errorBox) {
                                errorBox.textContent = msg;
                                errorBox.style.display = 'block';
                            } else {
                                alert(msg);
                            }
                        });
                    });
                });
            }

            // 2. Perbaikan otomatis foto HEIC lama yang sudah terlanjur tersimpan & tampil pecah di galeri admin.
            var grid = document.getElementById('route-photo-grid');
            if (grid) {
                var csrfToken = grid.dataset.csrf;
                var statusEl = document.getElementById('photo-sort-status');
                var repairing = {};

                function showCardFallbackNotice(card, text) {
                    var thumb = card.querySelector('.photo-sort-thumb');
                    if (!thumb || thumb.querySelector('.js-photo-broken-note')) return;
                    var note = document.createElement('div');
                    note.className = 'js-photo-broken-note';
                    note.style.cssText = 'position:absolute;inset:0;z-index:1;pointer-events:none;display:flex;align-items:center;justify-content:center;padding:2.2rem 1rem 1rem;text-align:center;font-size:0.78rem;line-height:1.35;color:var(--ink-soft);background:var(--surface-2);';
                    note.textContent = text;
                    thumb.appendChild(note);
                }

                function tryRepairCard(card, img) {
                    var photoId = card.dataset.photoId;
                    var convertUrl = card.dataset.convertUrl;
                    if (!photoId || repairing[photoId]) return;
                    repairing[photoId] = true;

                    var origSrc = img.getAttribute('src');
                    if (!origSrc) return;

                    fetch(origSrc, { credentials: 'same-origin' })
                        .then(function (res) {
                            if (!res.ok) {
                                var err = new Error('HTTP ' + res.status);
                                err.status = res.status;
                                throw err;
                            }
                            return res.blob();
                        })
                        .then(function (blob) {
                            return detectHeic(blob).then(function (det) {
                                if (!det.needsConvert && card.dataset.isHeic !== '1') {
                                    throw new Error('NOT_HEIC');
                                }
                                if (statusEl) {
                                    statusEl.textContent = 'Mengonversi foto HEIC lama ke JPG...';
                                    statusEl.className = 'photo-sort-status is-saving';
                                }
                                return convertHeicBlobToJpeg(blob);
                            });
                        })
                        .then(function (jpgBlob) {
                            // Tampilkan langsung hasil konversi sambil menyimpan permanen ke server (jika route tersedia).
                            var previewUrl = URL.createObjectURL(jpgBlob);
                            img.src = previewUrl;

                            if (!convertUrl) return;

                            var fd = new FormData();
                            fd.append('image', new File([jpgBlob], 'converted-' + photoId + '.jpg', { type: 'image/jpeg' }));

                            return fetch(convertUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: fd
                            }).then(function (res) {
                                if (!res.ok) throw new Error('HTTP ' + res.status);
                                return res.json();
                            }).then(function (data) {
                                if (data && data.image_url) {
                                    var finalUrl = data.image_url;
                                    var preload = new Image();
                                    preload.onload = function () {
                                        img.src = finalUrl;
                                        URL.revokeObjectURL(previewUrl);
                                    };
                                    preload.src = finalUrl;
                                }
                                card.dataset.isHeic = '0';
                                if (statusEl) {
                                    statusEl.textContent = 'Foto HEIC lama dikonversi ke JPG ✓';
                                    statusEl.className = 'photo-sort-status is-saved';
                                }
                            });
                        })
                        .catch(function (err) {
                            if (err && err.status === 404) {
                                showCardFallbackNotice(card, 'File gambar tidak ditemukan di server — hapus & unggah ulang.');
                            } else if (err && err.message !== 'NOT_HEIC') {
                                showCardFallbackNotice(card, 'Foto HEIC gagal dikonversi — hapus & unggah ulang versi JPG.');
                            }
                        });
                }

                grid.querySelectorAll('.js-photo-card').forEach(function (card) {
                    var img = card.querySelector('.js-route-photo-img');
                    if (!img) return;

                    img.addEventListener('error', function () {
                        tryRepairCard(card, img);
                    });

                    if (card.dataset.isHeic === '1' || (img.complete && img.naturalWidth === 0)) {
                        tryRepairCard(card, img);
                    }
                });
            }
        })();
    </script>
@endsection
