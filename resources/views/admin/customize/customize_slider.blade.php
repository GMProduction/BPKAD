@extends('admin.customize.base')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ---------- Tips ukuran gambar ---------- */
        .sl-tips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 22px;
            padding: 12px 14px;
            margin-bottom: 16px;
            background: var(--adm-latar);
            border: 1px solid var(--adm-garis-2);
            border-radius: 12px;
        }

        .sl-tips__item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--adm-teks-2);
        }

        .sl-tips__item .material-symbols-outlined {
            font-size: 19px;
            color: var(--adm-aksen);
        }

        .sl-ringkas {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin: 0 0 12px !important;
            font-size: 13px;
            color: #64748b;
        }

        .sl-ringkas b {
            color: var(--adm-teks);
        }

        .sl-kosong-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 16px;
            border-radius: 12px;
            background: var(--adm-aksen-lembut);
            border: 1px solid #ffd6c2;
            color: #9a3412;
            font-size: 13.5px;
        }

        .sl-kosong-info .material-symbols-outlined {
            font-size: 20px;
        }

        /* ---------- Grid kartu ---------- */
        .sl-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .sl-kartu {
            display: flex;
            flex-direction: column;
            background: #fff;
            border: 1px solid #e8ebf0;
            border-radius: 12px;
            overflow: hidden;
            transition: box-shadow .2s, transform .2s, opacity .25s;
        }

        .sl-kartu:hover {
            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
            transform: translateY(-2px);
        }

        .sl-kartu.sl-hilang {
            opacity: 0;
            transform: scale(.96);
        }

        /* Rasio mengikuti tampilan slider di Beranda (layar lebar ±1920 × 850) */
        .sl-kartu__gambar {
            position: relative;
            aspect-ratio: 1920 / 850;
            overflow: hidden;
            background: #f1f5f9;
        }

        .sl-kartu__gambar img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sl-kartu__hilang {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
        }

        .sl-kartu__hilang .material-symbols-outlined {
            font-size: 36px;
        }

        .sl-kartu__nomor {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, .72);
            color: #fff;
            font-size: 12px;
            backdrop-filter: blur(4px);
        }

        .sl-kartu__aksi {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 6px;
            opacity: 0;
            transition: opacity .2s;
        }

        .sl-kartu:hover .sl-kartu__aksi,
        .sl-kartu:focus-within .sl-kartu__aksi {
            opacity: 1;
        }

        @media (hover: none) {
            .sl-kartu__aksi {
                opacity: 1;
            }
        }

        .sl-ikon {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .94);
            color: #334155;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .18);
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .sl-ikon .material-symbols-outlined {
            font-size: 18px;
        }

        .sl-ikon:hover {
            background: #fff;
            color: var(--adm-teks);
        }

        .sl-ikon--hapus:hover {
            background: #fef2f2;
            color: #dc2626;
        }

        .sl-ikon:focus-visible {
            outline: 2px solid var(--adm-aksen);
            outline-offset: 2px;
        }

        .sl-kartu__info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 8px;
            padding: 10px 12px;
            min-height: 46px;
        }

        .sl-kartu__meta {
            flex: 1 1 auto;
            font-size: 12.5px;
            color: #64748b;
        }

        /* Kartu yang sedang diunggah */
        .sl-kartu--unggah img {
            opacity: .5;
        }

        .sl-progres {
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 12px;
            height: 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .75);
            overflow: hidden;
        }

        .sl-progres span {
            display: block;
            height: 100%;
            width: 0;
            background: var(--adm-aksen);
            transition: width .2s;
        }

        /* ---------- Kotak tambah gambar ---------- */
        .sl-tambah {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 170px;
            padding: 16px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            background: #fff;
            color: #64748b;
            text-align: center;
            cursor: pointer;
            transition: border-color .15s, background .15s;
        }

        .sl-tambah:hover,
        .sl-tambah:focus-visible,
        .sl-grid.sl-seret .sl-tambah {
            border-color: var(--adm-aksen);
            background: #fffaf7;
            outline: none;
        }

        .sl-tambah__ikon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--adm-aksen-lembut);
            color: var(--adm-aksen);
        }

        .sl-tambah__judul {
            font-weight: 600;
            color: var(--adm-teks);
            font-size: 14px;
        }

        .sl-tambah__teks {
            font-size: 12.5px;
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Slider Utama" ikon="view_carousel"
            deskripsi="Gambar besar yang tampil bergantian di bagian paling atas halaman Beranda.">
            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat di Beranda</x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="add_photo_alternate" id="sl-pilih">Tambah Gambar</x-admin.tombol>
            </x-slot:aksi>

            <div class="sl-tips">
                <span class="sl-tips__item"><span class="material-symbols-outlined" aria-hidden="true">aspect_ratio</span>
                    Disarankan gambar melebar ±1920 × 850 px</span>
                <span class="sl-tips__item"><span class="material-symbols-outlined" aria-hidden="true">image</span>
                    JPG, PNG, atau WEBP · maks 2 MB</span>
                <span class="sl-tips__item"><span class="material-symbols-outlined" aria-hidden="true">center_focus_strong</span>
                    Letakkan objek penting di tengah — tepi gambar bisa terpotong</span>
            </div>

            <div class="sl-kosong-info" id="sl-kosong" @if ($slides->isNotEmpty()) hidden @endif>
                <span class="material-symbols-outlined" aria-hidden="true">info</span>
                <span>Belum ada gambar slider. Bagian atas halaman Beranda akan kosong sampai ada gambar yang ditambahkan.</span>
            </div>

            <p class="sl-ringkas">
                <span><b id="sl-jumlah">{{ $slides->count() }}</b> gambar · diputar otomatis sesuai urutan</span>
            </p>

            <div class="sl-grid" id="sl-grid">
                @foreach ($slides as $s)
                    @include('admin.customize.partials.kartu-slider', ['s' => $s, 'nomor' => $loop->iteration])
                @endforeach

                <label class="sl-tambah" id="sl-tambah" for="sl-input" tabindex="0" role="button"
                    aria-label="Tambah gambar slider">
                    <span class="sl-tambah__ikon"><span class="material-symbols-outlined" aria-hidden="true">add_photo_alternate</span></span>
                    <span class="sl-tambah__judul">Tambah gambar</span>
                    <span class="sl-tambah__teks">Klik atau seret gambar ke sini<br>bisa beberapa sekaligus</span>
                </label>
            </div>
            <input type="file" id="sl-input" accept="image/jpeg,image/png,image/webp" multiple hidden>
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script>
        (function() {
            const MAKS = 2 * 1024 * 1024;
            const TIPE = /^image\/(jpeg|png|webp)$/;
            const TOKEN = document.querySelector('meta[name="csrf-token"]').content;
            const URL_UNGGAH = @json(route('customize.slider.store'));
            const URL_HAPUS = @json(url('admin/kustomisasi-slider/destroy'));

            const grid = document.getElementById('sl-grid');
            const tambah = document.getElementById('sl-tambah');
            const input = document.getElementById('sl-input');
            const kosong = document.getElementById('sl-kosong');
            const jumlah = document.getElementById('sl-jumlah');

            function perbaruiNomor() {
                const kartu = grid.querySelectorAll('.sl-kartu[data-slide]');
                kartu.forEach((k, i) => {
                    const n = i + 1;
                    const el = k.querySelector('[data-nomor]');
                    if (el) el.textContent = n;
                    k.querySelector('img')?.setAttribute('alt', 'Slide ' + n);
                    k.querySelector('[data-hapus]')?.setAttribute('aria-label', 'Hapus slide ' + n);
                });
                jumlah.textContent = kartu.length;
                kosong.hidden = kartu.length > 0;
            }

            // ---------- Unggah ----------
            function kartuUnggah(file) {
                const el = document.createElement('article');
                el.className = 'sl-kartu sl-kartu--unggah';
                el.innerHTML = '<div class="sl-kartu__gambar"><img alt=""><div class="sl-progres"><span></span></div></div>' +
                    '<div class="sl-kartu__info"><span class="sl-kartu__meta">Mengunggah… <b>0%</b></span></div>';
                el.querySelector('img').src = URL.createObjectURL(file);
                grid.insertBefore(el, tambah);
                return el;
            }

            function kirim(file, kartu) {
                return new Promise((selesai) => {
                    const fd = new FormData();
                    fd.append('_token', TOKEN);
                    fd.append('file', file);
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', URL_UNGGAH);
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.upload.onprogress = (e) => {
                        if (!e.lengthComputable) return;
                        const p = Math.round(e.loaded / e.total * 100);
                        kartu.querySelector('.sl-progres span').style.width = p + '%';
                        kartu.querySelector('.sl-kartu__meta b').textContent = p + '%';
                    };
                    xhr.onload = () => {
                        let res = {};
                        try {
                            res = JSON.parse(xhr.responseText);
                        } catch (e) {}
                        if (xhr.status === 200 && res.html) {
                            const t = document.createElement('template');
                            t.innerHTML = res.html.trim();
                            kartu.replaceWith(t.content.firstElementChild);
                            selesai(null);
                        } else {
                            kartu.remove();
                            selesai(file.name + ': ' + (res.message || (xhr.status === 413 ?
                                'Ukuran file terlalu besar.' : 'Gagal mengunggah.')));
                        }
                    };
                    xhr.onerror = () => {
                        kartu.remove();
                        selesai(file.name + ': Koneksi terputus.');
                    };
                    xhr.send(fd);
                });
            }

            async function unggah(files) {
                const galat = [];
                const valid = [];
                Array.from(files).forEach((f) => {
                    if (!TIPE.test(f.type)) galat.push(f.name + ': harus berformat JPG, PNG, atau WEBP.');
                    else if (f.size > MAKS) galat.push(f.name + ': ukuran ' + (f.size / 1048576).toFixed(1) + ' MB, maksimal 2 MB.');
                    else valid.push(f);
                });

                // Siapkan semua kartu dulu, lalu unggah satu per satu agar server tidak terbebani
                const antre = valid.map((f) => [f, kartuUnggah(f)]);
                let berhasil = 0;
                for (const [f, k] of antre) {
                    const err = await kirim(f, k);
                    if (err) galat.push(err);
                    else berhasil++;
                    perbaruiNomor();
                }
                input.value = '';

                if (galat.length) {
                    Swal.fire({
                        icon: berhasil ? 'warning' : 'error',
                        title: berhasil ? berhasil + ' gambar ditambahkan, sebagian gagal' : 'Gambar tidak dapat diunggah',
                        html: '<ul style="text-align:left;margin:0;padding-left:18px">' +
                            galat.map((g) => '<li>' + esc(g) + '</li>').join('') + '</ul>'
                    });
                } else if (berhasil) {
                    Swal.fire({
                        icon: 'success',
                        text: berhasil + ' gambar ditambahkan ke slider.',
                        timer: 1600,
                        showConfirmButton: false
                    });
                }
            }

            const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            document.getElementById('sl-pilih').addEventListener('click', () => input.click());
            tambah.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    input.click();
                }
            });
            input.addEventListener('change', () => input.files.length && unggah(input.files));

            // Seret & lepas ke area grid
            ['dragenter', 'dragover'].forEach((ev) => grid.addEventListener(ev, (e) => {
                if (![...(e.dataTransfer?.types || [])].includes('Files')) return;
                e.preventDefault();
                grid.classList.add('sl-seret');
            }));
            ['dragleave', 'drop'].forEach((ev) => grid.addEventListener(ev, (e) => {
                if (ev === 'dragleave' && grid.contains(e.relatedTarget)) return;
                grid.classList.remove('sl-seret');
            }));
            grid.addEventListener('drop', (e) => {
                if (!e.dataTransfer?.files?.length) return;
                e.preventDefault();
                unggah(e.dataTransfer.files);
            });

            // ---------- Hapus ----------
            grid.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-hapus]');
                if (!btn) return;
                const kartu = btn.closest('.sl-kartu');
                const nomor = kartu.querySelector('[data-nomor]')?.textContent || '';
                const gambar = kartu.querySelector('img')?.src;
                Swal.fire({
                    title: 'Hapus slide ' + nomor + '?',
                    text: 'Gambar akan hilang dari Beranda dan file-nya dihapus permanen.',
                    imageUrl: gambar || undefined,
                    imageHeight: gambar ? 140 : undefined,
                    imageAlt: '',
                    icon: gambar ? undefined : 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    btn.disabled = true;
                    fetch(URL_HAPUS + '/' + encodeURIComponent(btn.dataset.hapus), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': TOKEN,
                                'Accept': 'application/json'
                            }
                        })
                        // 404 = gambar sudah terhapus (mis. dari tab lain) → cukup hilangkan dari tampilan
                        .then((res) => res.json().catch(() => ({})).then((j) => ({
                            ok: res.ok || res.status === 404,
                            j
                        })))
                        .then(({
                            ok,
                            j
                        }) => {
                            if (!ok) throw new Error(j.message || 'Gambar gagal dihapus.');
                            kartu.classList.add('sl-hilang');
                            setTimeout(() => {
                                kartu.remove();
                                perbaruiNomor();
                            }, 250);
                        })
                        .catch((err) => {
                            btn.disabled = false;
                            Swal.fire({
                                icon: 'error',
                                text: err.message || 'Gambar gagal dihapus.'
                            });
                        });
                });
            });
        })();
    </script>
@endsection
