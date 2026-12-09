@extends('admin.customize.base')

@section('judul', 'Kustomisasi Bidang BPKAD')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="{{ asset('js/admin/summernote-bs5.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/admin/summernote-bs5.min.js') }}"></script>

    <style>
        /* ==========================================================================
           Gaya Modul Kustomisasi Bidang (Prefix bd-)
           ========================================================================== */

        /* Navigasi Tab Bidang */
        .bd-nav-tabs {
            display: flex;
            gap: 8px;
            padding: 8px;
            background: #f8fafc;
            border: 1px solid var(--adm-garis-2);
            border-radius: var(--adm-radius);
            margin-bottom: 24px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .bd-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: var(--adm-teks-2);
            font-size: 13.5px;
            font-weight: 500;
            white-space: nowrap;
            cursor: pointer;
            transition: all .2s ease;
            user-select: none;
        }

        .bd-tab-btn .material-symbols-outlined {
            font-size: 19px;
            color: #64748b;
            transition: color .2s ease;
        }

        .bd-tab-btn:hover {
            color: var(--adm-teks);
            background: #ffffff;
            border-color: var(--adm-garis-2);
        }

        .bd-tab-btn.aktif {
            color: var(--adm-aksen);
            background: #ffffff;
            border-color: #fed7aa;
            box-shadow: 0 2px 8px rgba(255, 68, 0, .08);
            font-weight: 600;
        }

        .bd-tab-btn.aktif .material-symbols-outlined {
            color: var(--adm-aksen);
        }

        .bd-tab-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #e2e8f0;
            color: #475569;
            transition: all .2s ease;
        }

        .bd-tab-btn.aktif .bd-tab-badge {
            background: var(--adm-aksen-lembut);
            color: var(--adm-aksen);
        }

        /* Pane Tab */
        .bd-pane {
            display: none;
        }

        .bd-pane.aktif {
            display: block;
        }

        /* Header Sub-Halaman Bidang */
        .bd-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 20px;
            margin-bottom: 24px;
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 12px;
        }

        .bd-header__info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .bd-header__ikon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--adm-aksen-lembut);
            color: var(--adm-aksen);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .bd-header__ikon .material-symbols-outlined {
            font-size: 26px;
        }

        .bd-header__teks h3 {
            font-size: 17px;
            font-weight: 600;
            margin: 0 0 4px;
            color: var(--adm-teks);
        }

        .bd-header__teks p {
            font-size: 13px;
            color: var(--adm-teks-2);
            margin: 0;
            max-width: 680px;
            line-height: 1.5;
        }

        /* Seksi Panel di dalam Pane */
        .bd-seksi {
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 24px;
        }

        .bd-seksi__judul {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--adm-garis-2);
        }

        .bd-seksi__judul-kiri {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bd-seksi__judul-kiri .material-symbols-outlined {
            font-size: 22px;
            color: var(--adm-aksen);
        }

        .bd-seksi__judul-kiri h4 {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            color: var(--adm-teks);
        }

        .bd-seksi__subjudul {
            font-size: 13px;
            color: var(--adm-teks-2);
            margin: 0;
        }

        /* Area Unggah Foto */
        .bd-unggah-area {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 28px 20px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: all .2s ease;
            margin-bottom: 20px;
        }

        .bd-unggah-area:hover,
        .bd-unggah-area.seret-aktif {
            border-color: var(--adm-aksen);
            background: #fffaf7;
        }

        .bd-unggah-area__ikon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--adm-aksen);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
        }

        .bd-unggah-area__ikon .material-symbols-outlined {
            font-size: 24px;
        }

        .bd-unggah-area__teks {
            font-size: 13.5px;
            color: var(--adm-teks);
            font-weight: 500;
            margin: 0;
        }

        .bd-unggah-area__teks b {
            color: var(--adm-aksen);
        }

        .bd-unggah-area__info {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }

        .bd-unggah-area input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* Progres Unggah */
        .bd-progres-container {
            display: none;
            margin-bottom: 18px;
            padding: 12px 14px;
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 10px;
        }

        .bd-progres-bar {
            height: 6px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            margin-top: 8px;
        }

        .bd-progres-bar span {
            display: block;
            height: 100%;
            width: 0%;
            background: var(--adm-aksen);
            transition: width .2s ease;
        }

        /* Grid Galeri Foto */
        .bd-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }

        .bd-kartu {
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all .2s ease;
        }

        .bd-kartu:hover {
            box-shadow: 0 6px 18px rgba(15, 23, 42, .08);
            transform: translateY(-2px);
            border-color: #cbd5e1;
        }

        .bd-kartu.hilang {
            opacity: 0;
            transform: scale(.95);
        }

        .bd-kartu__gambar {
            position: relative;
            aspect-ratio: 16 / 10;
            background: #f1f5f9;
            overflow: hidden;
        }

        .bd-kartu__gambar img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .25s ease;
        }

        .bd-kartu:hover .bd-kartu__gambar img {
            transform: scale(1.03);
        }

        .bd-kartu__rusak {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #94a3b8;
            font-size: 12px;
            background: #f8fafc;
        }

        .bd-kartu__rusak .material-symbols-outlined {
            font-size: 28px;
            color: #cbd5e1;
        }

        .bd-kartu__aksi {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 6px;
            opacity: 0;
            transform: translateY(-4px);
            transition: all .2s ease;
            z-index: 2;
        }

        .bd-kartu:hover .bd-kartu__aksi,
        .bd-kartu:focus-within .bd-kartu__aksi {
            opacity: 1;
            transform: translateY(0);
        }

        .bd-ikon-aksi {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, .94);
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .14);
            cursor: pointer;
            transition: all .15s ease;
            text-decoration: none;
        }

        .bd-ikon-aksi .material-symbols-outlined {
            font-size: 17px;
        }

        .bd-ikon-aksi:hover {
            background: #ffffff;
            color: var(--adm-teks);
        }

        .bd-ikon-aksi--bahaya:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .bd-kartu__info {
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }

        .bd-kartu__meta {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Form Uraian Bidang */
        .bd-form-grup {
            margin-bottom: 22px;
        }

        .bd-form-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--adm-teks);
        }

        .bd-form-ket {
            font-size: 12px;
            color: var(--adm-teks-2);
            font-weight: normal;
        }

        .bd-form-bantuan {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
            line-height: 1.4;
        }

        /* Summernote Overrides */
        .note-editor.note-frame {
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            overflow: hidden;
        }

        .note-editor.note-frame:focus-within {
            border-color: var(--adm-aksen) !important;
            box-shadow: 0 0 0 3px rgba(255, 68, 0, .12) !important;
        }

        .note-toolbar {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .note-statusbar {
            background: #f8fafc !important;
            border-top: 1px solid #e2e8f0 !important;
        }

        /* Footer Aksi Form */
        .bd-form-aksi {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 1px solid var(--adm-garis-2);
        }

        @media (max-width: 768px) {
            .bd-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .bd-header__info {
                width: 100%;
            }

            .bd-grid {
                grid-template-columns: 1fr;
            }

            .bd-form-aksi {
                flex-direction: column-reverse;
                width: 100%;
            }

            .bd-form-aksi > * {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Kustomisasi Bidang BPKAD" ikon="apartment"
            deskripsi="Kelola uraian tugas pokok, sub bidang, serta galeri foto dokumentasi kegiatan untuk 5 bidang BPKAD Kota Surakarta.">
            <x-slot:aksi>
                <div class="dropdown d-inline-block">
                    <button class="adm-tombol adm-tombol--garis dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                        <span>Lihat di Website</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        @foreach ($sectors as $key => $sec)
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ url($sec['meta']['url']) }}"
                                    target="_blank" rel="noopener">
                                    <span class="material-symbols-outlined fs-6 text-muted" aria-hidden="true">{{ $sec['meta']['ikon'] }}</span>
                                    <span>{{ $sec['meta']['nama'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </x-slot:aksi>

            {{-- Navigasi Tab 5 Bidang --}}
            <nav class="bd-nav-tabs" role="tablist" aria-label="Pilihan Bidang">
                @foreach ($sectors as $key => $sec)
                    <button type="button"
                        role="tab"
                        class="bd-tab-btn {{ $tabAktif === $key ? 'aktif' : '' }}"
                        id="tab-btn-{{ $key }}"
                        data-tab="{{ $key }}"
                        aria-controls="panel-{{ $key }}"
                        aria-selected="{{ $tabAktif === $key ? 'true' : 'false' }}">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $sec['meta']['ikon'] }}</span>
                        <span>{{ $sec['meta']['nama'] }}</span>
                        <span class="bd-tab-badge" id="badge-count-{{ $key }}" title="{{ count($sec['images']) }} foto kegiatan">
                            {{ count($sec['images']) }}
                        </span>
                    </button>
                @endforeach
            </nav>

            {{-- Konten Tab Tiap Bidang --}}
            @foreach ($sectors as $key => $sec)
                <div class="bd-pane {{ $tabAktif === $key ? 'aktif' : '' }}" id="panel-{{ $key }}"
                    role="tabpanel" aria-labelledby="tab-btn-{{ $key }}">

                    {{-- Header Keterangan Bidang --}}
                    <div class="bd-header">
                        <div class="bd-header__info">
                            <div class="bd-header__ikon">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $sec['meta']['ikon'] }}</span>
                            </div>
                            <div class="bd-header__teks">
                                <h3>{{ $sec['meta']['nama'] }}</h3>
                                <p>{{ $sec['meta']['deskripsi'] }}</p>
                            </div>
                        </div>
                        <x-admin.tombol varian="garis" ukuran="kecil" ikon="open_in_new"
                            href="{{ url($sec['meta']['url']) }}" target="_blank" rel="noopener">
                            Buka Halaman Publik
                        </x-admin.tombol>
                    </div>

                    {{-- Seksi 1: Galeri Foto Dokumentasi Kegiatan Bidang --}}
                    <section class="bd-seksi" aria-labelledby="judul-galeri-{{ $key }}">
                        <div class="bd-seksi__judul">
                            <div>
                                <div class="bd-seksi__judul-kiri">
                                    <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
                                    <h4 id="judul-galeri-{{ $key }}">Galeri Foto Kegiatan {{ $sec['meta']['nama'] }}</h4>
                                </div>
                                <p class="bd-seksi__subjudul mt-1">
                                    Foto kegiatan bidang ditampilkan pada galeri di halaman publik. Maksimal ukuran file 2 MB per foto (JPG, PNG, WEBP).
                                </p>
                            </div>
                            <div>
                                <x-admin.lencana warna="abu" ikon="photo_camera">
                                    <span id="label-foto-count-{{ $key }}">{{ count($sec['images']) }} Foto Tersimpan</span>
                                </x-admin.lencana>
                            </div>
                        </div>

                        {{-- Area Drop & Upload Foto --}}
                        <div class="bd-unggah-area" id="drop-area-{{ $key }}" data-type="{{ $key }}">
                            <div class="bd-unggah-area__ikon">
                                <span class="material-symbols-outlined" aria-hidden="true">cloud_upload</span>
                            </div>
                            <p class="bd-unggah-area__teks">
                                <b>Pilih foto</b> atau seret dan lepas file ke sini
                            </p>
                            <p class="bd-unggah-area__info">
                                Format didukung: JPG, JPEG, PNG, WEBP &middot; Maksimal 2 MB per foto &middot; Bisa pilih beberapa file sekaligus
                            </p>
                            <input type="file" class="bd-file-input" data-type="{{ $key }}"
                                accept="image/jpeg,image/png,image/webp,image/jpg" multiple>
                        </div>

                        {{-- Bar Indikator Progres Unggah --}}
                        <div class="bd-progres-container" id="progres-box-{{ $key }}">
                            <div class="d-flex align-items-center justify-content-between font-monospace" style="font-size: 12px;">
                                <span id="progres-teks-{{ $key }}">Mengunggah foto...</span>
                                <span id="progres-persen-{{ $key }}">0%</span>
                            </div>
                            <div class="bd-progres-bar">
                                <span id="progres-bar-{{ $key }}"></span>
                            </div>
                        </div>

                        {{-- Grid Kartu Foto --}}
                        <div class="bd-grid" id="grid-foto-{{ $key }}">
                            @forelse ($sec['images'] as $img)
                                <article class="bd-kartu" id="kartu-foto-{{ $img['id'] }}" data-id="{{ $img['id'] }}">
                                    <div class="bd-kartu__gambar">
                                        @if ($img['ada'])
                                            <img src="{{ $img['url'] }}" alt="Dokumentasi {{ $sec['meta']['nama'] }}" loading="lazy">
                                        @else
                                            <div class="bd-kartu__rusak">
                                                <span class="material-symbols-outlined" aria-hidden="true">broken_image</span>
                                                <span>File fisik tidak ditemukan</span>
                                            </div>
                                        @endif
                                        <div class="bd-kartu__aksi">
                                            @if ($img['ada'])
                                                <a href="{{ $img['url'] }}" target="_blank" rel="noopener"
                                                    class="bd-ikon-aksi" title="Lihat ukuran penuh"
                                                    aria-label="Lihat foto ukuran penuh">
                                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_full</span>
                                                </a>
                                            @endif
                                            <button type="button" class="bd-ikon-aksi bd-ikon-aksi--bahaya btn-hapus-foto"
                                                data-id="{{ $img['id'] }}"
                                                data-type="{{ $key }}"
                                                data-url="{{ route('customize.bidang.image.destroy', $img['id']) }}"
                                                title="Hapus foto"
                                                aria-label="Hapus foto dokumentasi">
                                                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="bd-kartu__info">
                                        <span class="bd-kartu__meta">
                                            @if ($img['lebar'])
                                                {{ $img['lebar'] }} &times; {{ $img['tinggi'] }} px &middot; {{ $img['ukuran'] }}
                                            @elseif ($img['ada'])
                                                {{ $img['ukuran'] }}
                                            @else
                                                File hilang
                                            @endif
                                        </span>
                                        @if ($img['ada'])
                                            <x-admin.lencana warna="hijau">Tersimpan</x-admin.lencana>
                                        @else
                                            <x-admin.lencana warna="merah">Perlu diganti</x-admin.lencana>
                                        @endif
                                    </div>
                                </article>
                            @empty
                                <div class="col-12 w-100 bd-kosong-box" id="kosong-foto-{{ $key }}">
                                    <x-admin.kosong ikon="photo_library" judul="Belum Ada Foto Kegiatan">
                                        Belum ada dokumentasi foto kegiatan untuk {{ $sec['meta']['nama'] }}. Unggah foto melalui area di atas agar tampil pada galeri halaman publik.
                                    </x-admin.kosong>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- Seksi 2: Uraian Tugas Pokok & Sub Bidang --}}
                    <section class="bd-seksi" aria-labelledby="judul-uraian-{{ $key }}">
                        <div class="bd-seksi__judul">
                            <div>
                                <div class="bd-seksi__judul-kiri">
                                    <span class="material-symbols-outlined" aria-hidden="true">edit_note</span>
                                    <h4 id="judul-uraian-{{ $key }}">Uraian Tugas Pokok &amp; Sub Bidang</h4>
                                </div>
                                <p class="bd-seksi__subjudul mt-1">
                                    Ubah teks tugas pokok, sub bidang, dan tugas sub bidang yang tampil di halaman profil {{ $sec['meta']['nama'] }}.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('customize.bidang.simpan') }}" method="POST" class="bd-form" id="form-bidang-{{ $key }}">
                            @csrf
                            <input type="hidden" name="type" value="{{ $key }}">

                            {{-- 1. Tugas Pokok Bidang --}}
                            <div class="bd-form-grup">
                                <label class="bd-form-label" for="job-{{ $key }}">
                                    <span>Tugas Pokok &amp; Fungsi {{ $sec['meta']['nama'] }}</span>
                                    <span class="bd-form-ket">Format teks kaya (WYSIWYG)</span>
                                </label>
                                <textarea class="form-control summernote-bidang" id="job-{{ $key }}" name="job"
                                    data-tinggi="220">{{ old('type') === $key ? old('job') : ($sec['data'] ? $sec['data']->job : '') }}</textarea>
                                <p class="bd-form-bantuan">
                                    Tugas pokok dan fungsi utama bidang. Tampil pada kartu teratas di halaman publik {{ $sec['meta']['nama'] }}.
                                </p>
                            </div>

                            {{-- 2. Sub Bidang --}}
                            <div class="bd-form-grup">
                                <label class="bd-form-label" for="sub_sector-{{ $key }}">
                                    <span>Daftar Sub Bidang / Sub Bagian</span>
                                    <span class="bd-form-ket">Format teks kaya (WYSIWYG)</span>
                                </label>
                                <textarea class="form-control summernote-bidang" id="sub_sector-{{ $key }}" name="sub_sector"
                                    data-tinggi="180">{{ old('type') === $key ? old('sub_sector') : ($sec['data'] ? $sec['data']->sub_sector : '') }}</textarea>
                                <p class="bd-form-bantuan">
                                    Daftar sub bidang atau seksi unit kerja yang bernaung di bawah {{ $sec['meta']['nama'] }}.
                                </p>
                            </div>

                            {{-- 3. Tugas Sub Bidang --}}
                            <div class="bd-form-grup">
                                <label class="bd-form-label" for="sub_sector_job-{{ $key }}">
                                    <span>Tugas Pokok Sub Bidang / Sub Bagian</span>
                                    <span class="bd-form-ket">Format teks kaya (WYSIWYG)</span>
                                </label>
                                <textarea class="form-control summernote-bidang" id="sub_sector_job-{{ $key }}" name="sub_sector_job"
                                    data-tinggi="280">{{ old('type') === $key ? old('sub_sector_job') : ($sec['data'] ? $sec['data']->sub_sector_job : '') }}</textarea>
                                <p class="bd-form-bantuan">
                                    Penjabaran tugas kerja rinci untuk masing-masing sub bidang atau seksi unit kerja.
                                </p>
                            </div>

                            {{-- Tombol Aksi Form --}}
                            <div class="bd-form-aksi">
                                <x-admin.tombol varian="garis" ikon="refresh" type="reset" class="btn-reset-form"
                                    data-form="form-bidang-{{ $key }}">
                                    Batal Perubahan
                                </x-admin.tombol>
                                <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-{{ $key }}">
                                    Simpan Perubahan {{ $sec['meta']['nama'] }}
                                </x-admin.tombol>
                            </div>
                        </form>
                    </section>
                </div>
            @endforeach
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script>
        $(function() {
            const URL_UPLOAD = @json(route('customize.bidang.image.upload'));
            const CSRF_TOKEN = '{{ csrf_token() }}';
            const MAKS_BYTE = 2048 * 1024; // 2 MB

            // -------------------------------------------------------------
            // Inisialisasi Editor Summernote
            // -------------------------------------------------------------
            $('.summernote-bidang').each(function() {
                const tinggi = parseInt($(this).data('tinggi'), 10) || 200;
                $(this).summernote({
                    placeholder: 'Tulis uraian di sini...',
                    tabsize: 2,
                    height: tinggi,
                    minHeight: Math.max(120, tinggi - 60),
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            });

            // -------------------------------------------------------------
            // Navigasi Tab Bidang
            // -------------------------------------------------------------
            function aktifkanTab(tabId, updateUrl = true) {
                if (!tabId || !$(`#panel-${tabId}`).length) return;

                $('.bd-tab-btn').removeClass('aktif').attr('aria-selected', 'false');
                $(`.bd-tab-btn[data-tab="${tabId}"]`).addClass('aktif').attr('aria-selected', 'true');

                $('.bd-pane').removeClass('aktif');
                $(`#panel-${tabId}`).addClass('aktif');

                if (updateUrl && history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabId);
                    history.replaceState(null, '', url.toString());
                }
            }

            $('.bd-tab-btn').on('click', function() {
                const tabId = $(this).data('tab');
                aktifkanTab(tabId, true);
            });

            // Baca parameter tab dari URL jika ada
            const urlParams = new URLSearchParams(window.location.search);
            const initialTab = urlParams.get('tab');
            if (initialTab && $(`#panel-${initialTab}`).length) {
                aktifkanTab(initialTab, false);
            }

            // -------------------------------------------------------------
            // Reset Form Summernote
            // -------------------------------------------------------------
            $('.btn-reset-form').on('click', function() {
                const formId = $(this).data('form');
                setTimeout(() => {
                    $(`#${formId} .summernote-bidang`).each(function() {
                        $(this).summernote('reset');
                    });
                }, 50);
            });

            // -------------------------------------------------------------
            // Update Indikator Jumlah Foto
            // -------------------------------------------------------------
            function updateJumlahFoto(type) {
                const count = $(`#grid-foto-${type} .bd-kartu`).length;
                $(`#badge-count-${type}`).text(count);
                $(`#label-foto-count-${type}`).text(`${count} Foto Tersimpan`);

                if (count === 0) {
                    if (!$(`#kosong-foto-${type}`).length) {
                        const namaBidang = $(`#tab-btn-${type} span:not(.material-symbols-outlined):not(.bd-tab-badge)`).text().trim();
                        $(`#grid-foto-${type}`).html(`
                            <div class="col-12 w-100 bd-kosong-box" id="kosong-foto-${type}">
                                <div class="adm-kosong">
                                    <div class="adm-kosong__ikon">
                                        <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
                                    </div>
                                    <h4 class="adm-kosong__judul">Belum Ada Foto Kegiatan</h4>
                                    <p class="adm-kosong__teks">
                                        Belum ada dokumentasi foto kegiatan untuk ${namaBidang}. Unggah foto melalui area di atas agar tampil pada galeri halaman publik.
                                    </p>
                                </div>
                            </div>
                        `);
                    }
                } else {
                    $(`#kosong-foto-${type}`).remove();
                }
            }

            // -------------------------------------------------------------
            // Upload Foto Mandiri (AJAX Tanpa Dropzone)
            // -------------------------------------------------------------
            $('.bd-file-input').on('change', function(e) {
                const files = e.target.files;
                const type = $(this).data('type');
                if (files && files.length > 0) {
                    unggahKumpulanFoto(type, Array.from(files));
                }
                $(this).val('');
            });

            // Efek Drag and Drop
            $('.bd-unggah-area').on('dragover dragenter', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('seret-aktif');
            }).on('dragleave dragend drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('seret-aktif');
            }).on('drop', function(e) {
                const type = $(this).data('type');
                const dt = e.originalEvent.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    unggahKumpulanFoto(type, Array.from(dt.files));
                }
            });

            async function unggahKumpulanFoto(type, files) {
                const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
                const progresBox = $(`#progres-box-${type}`);
                const progresBar = $(`#progres-bar-${type}`);
                const progresTeks = $(`#progres-teks-${type}`);
                const progresPersen = $(`#progres-persen-${type}`);

                progresBox.show();
                progresBar.css('width', '0%');
                progresPersen.text('0%');

                let sukses = 0;
                let gagal = 0;
                const total = files.length;

                for (let i = 0; i < total; i++) {
                    const file = files[i];

                    // Validasi klien
                    if (!validTypes.includes(file.type.toLowerCase())) {
                        gagal++;
                        Swal.fire({
                            icon: 'error',
                            title: 'Format Tidak Didukung',
                            text: `File "${file.name}" bukan format gambar yang didukung (gunakan JPG, PNG, atau WEBP).`
                        });
                        continue;
                    }

                    if (file.size > MAKS_BYTE) {
                        gagal++;
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran Terlalu Besar',
                            text: `File "${file.name}" berukuran ${(file.size / 1048576).toFixed(2)} MB (maksimal 2 MB).`
                        });
                        continue;
                    }

                    progresTeks.text(`Mengunggah ${i + 1} dari ${total}: ${file.name}...`);
                    const fd = new FormData();
                    fd.append('type', type);
                    fd.append('image', file);
                    fd.append('_token', CSRF_TOKEN);

                    try {
                        const res = await $.ajax({
                            url: URL_UPLOAD,
                            type: 'POST',
                            data: fd,
                            processData: false,
                            contentType: false,
                            xhr: function() {
                                const xhr = new window.XMLHttpRequest();
                                xhr.upload.addEventListener('progress', function(evt) {
                                    if (evt.lengthComputable) {
                                        const filePercent = (evt.loaded / evt.total);
                                        const overallPercent = Math.round(((i + filePercent) / total) * 100);
                                        progresBar.css('width', overallPercent + '%');
                                        progresPersen.text(overallPercent + '%');
                                    }
                                }, false);
                                return xhr;
                            }
                        });

                        if (res.status === 200 && res.payload) {
                            sukses++;
                            tambahkanKartuFoto(type, res.payload);
                        } else {
                            gagal++;
                        }
                    } catch (xhr) {
                        gagal++;
                        const msg = xhr.responseJSON?.message || `Gagal mengunggah ${file.name}.`;
                        Swal.fire({
                            icon: 'error',
                            title: 'Unggah Gagal',
                            text: msg
                        });
                    }
                }

                progresBar.css('width', '100%');
                progresPersen.text('100%');
                progresTeks.text(`Selesai: ${sukses} berhasil diunggah.`);
                setTimeout(() => {
                    progresBox.fadeOut(300);
                }, 1800);

                updateJumlahFoto(type);

                if (sukses > 0) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: `${sukses} foto kegiatan berhasil diunggah dan disimpan.`,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            }

            function tambahkanKartuFoto(type, payload) {
                $(`#kosong-foto-${type}`).remove();
                const namaBidang = $(`#tab-btn-${type} span:not(.material-symbols-outlined):not(.bd-tab-badge)`).text().trim();
                const html = `
                    <article class="bd-kartu" id="kartu-foto-${payload.id}" data-id="${payload.id}">
                        <div class="bd-kartu__gambar">
                            <img src="${payload.url || payload.image}" alt="Dokumentasi ${namaBidang}" loading="lazy">
                            <div class="bd-kartu__aksi">
                                <a href="${payload.url || payload.image}" target="_blank" rel="noopener"
                                    class="bd-ikon-aksi" title="Lihat ukuran penuh"
                                    aria-label="Lihat foto ukuran penuh">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_full</span>
                                </a>
                                <button type="button" class="bd-ikon-aksi bd-ikon-aksi--bahaya btn-hapus-foto"
                                    data-id="${payload.id}"
                                    data-type="${type}"
                                    data-url="/admin/kustomisasi-bidang/image/destroy/${payload.id}"
                                    title="Hapus foto"
                                    aria-label="Hapus foto dokumentasi">
                                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                                </button>
                            </div>
                        </div>
                        <div class="bd-kartu__info">
                            <span class="bd-kartu__meta">
                                ${payload.lebar ? `${payload.lebar} &times; ${payload.tinggi} px &middot; ${payload.ukuran}` : (payload.ukuran || '')}
                            </span>
                            <span class="adm-lencana adm-lencana--hijau">Baru</span>
                        </div>
                    </article>
                `;
                $(`#grid-foto-${type}`).prepend(html);
                updateJumlahFoto(type);
            }

            // -------------------------------------------------------------
            // Hapus Foto via AJAX dengan Konfirmasi SweetAlert2
            // -------------------------------------------------------------
            $(document).on('click', '.btn-hapus-foto', function(e) {
                e.preventDefault();
                const btn = $(this);
                const id = btn.data('id');
                const type = btn.data('type');
                const url = btn.data('url') || `/admin/kustomisasi-bidang/image/destroy/${id}`;

                Swal.fire({
                    title: 'Hapus Foto Kegiatan?',
                    text: 'Foto ini akan dihapus secara permanen dari server dan halaman publik bidang.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff4400',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        btn.prop('disabled', true);
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                _token: CSRF_TOKEN,
                                action: 2,
                                id: id
                            },
                            success: function(res) {
                                const kartu = $(`#kartu-foto-${id}`);
                                kartu.addClass('hilang');
                                setTimeout(() => {
                                    kartu.remove();
                                    updateJumlahFoto(type);
                                }, 220);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: res.message || 'Foto kegiatan berhasil dihapus.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            },
                            error: function(xhr) {
                                btn.prop('disabled', false);
                                const msg = xhr.responseJSON?.message || 'Gagal menghapus gambar.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: msg
                                });
                            }
                        });
                    }
                });
            });

            // -------------------------------------------------------------
            // Indikator Loading Saat Simpan Form
            // -------------------------------------------------------------
            $('.bd-form').on('submit', function() {
                const btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).html(`
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Menyimpan...
                `);
            });
        });
    </script>
@endsection
