@extends('admin.base')

@section('judul', 'Kustomisasi Layanan')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Navigasi Tab Layanan */
        .lyn-nav-tabs {
            display: flex;
            gap: 8px;
            padding: 8px;
            background: #f8fafc;
            border: 1px solid var(--adm-garis);
            border-radius: var(--adm-radius);
            margin-bottom: 24px;
            overflow-x: auto;
            flex-wrap: nowrap;
        }

        .lyn-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--adm-teks-2);
            cursor: pointer;
            white-space: nowrap;
            transition: all .2s ease;
            text-decoration: none;
        }

        .lyn-tab-btn .material-symbols-outlined {
            font-size: 19px;
            color: #64748b;
            transition: color .2s ease;
        }

        .lyn-tab-btn:hover {
            color: var(--adm-teks);
            background: #ffffff;
            border-color: var(--adm-garis-2);
        }

        .lyn-tab-btn.aktif {
            color: var(--adm-aksen);
            background: #ffffff;
            border-color: #fed7aa;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .lyn-tab-btn.aktif .material-symbols-outlined {
            color: var(--adm-aksen);
        }

        /* Pane Tab */
        .lyn-pane {
            display: none;
        }

        .lyn-pane.aktif {
            display: block;
            animation: lynFade .2s ease;
        }

        @keyframes lynFade {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card Section Header */
        .lyn-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--adm-garis);
            flex-wrap: wrap;
        }

        .lyn-section-info h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--adm-teks);
            margin: 0 0 4px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .lyn-section-info p {
            font-size: 13px;
            color: var(--adm-teks-2);
            margin: 0;
        }

        /* Preview Gambar Box */
        .lyn-preview-box {
            background: #f8fafc;
            border: 1px dashed var(--adm-garis-2);
            border-radius: var(--adm-radius);
            padding: 24px;
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .lyn-preview-img {
            max-width: 100%;
            max-height: 380px;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            background: #ffffff;
            border: 1px solid var(--adm-garis);
        }

        .lyn-preview-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
        }

        .lyn-preview-placeholder .material-symbols-outlined {
            font-size: 48px;
        }

        /* SKM Table Grid styling */
        .lyn-skm-quarter {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 8px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid var(--adm-garis);
            min-width: 130px;
        }

        .lyn-skm-thumb {
            width: 70px;
            height: 52px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--adm-garis);
            background: #fff;
        }

        .lyn-skm-kosong {
            width: 70px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-radius: 4px;
            border: 1px dashed #cbd5e1;
            color: #94a3b8;
        }

        .lyn-skm-kosong .material-symbols-outlined {
            font-size: 24px;
        }

        .lyn-skm-actions {
            display: inline-flex;
            gap: 4px;
        }

        @media (max-width: 768px) {
            .lyn-nav-tabs {
                gap: 4px;
                padding: 6px;
            }
            .lyn-tab-btn {
                padding: 7px 12px;
                font-size: 12.5px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Kustomisasi Layanan" ikon="support_agent"
            deskripsi="Kelola maklumat pelayanan, standar pelayanan per bidang, survei kepuasan masyarakat (SKM), dan informasi layanan.">

            {{-- Navigasi 4 Tab --}}
            <nav class="lyn-nav-tabs" role="tablist" aria-label="Navigasi Menu Layanan">
                <button type="button" role="tab" class="lyn-tab-btn aktif" id="tab-btn-maklumat" data-tab="maklumat"
                    aria-controls="panel-maklumat" aria-selected="true">
                    <span class="material-symbols-outlined">campaign</span>
                    <span>Maklumat Pelayanan</span>
                </button>
                <button type="button" role="tab" class="lyn-tab-btn" id="tab-btn-standar" data-tab="standar"
                    aria-controls="panel-standar" aria-selected="false">
                    <span class="material-symbols-outlined">rule_folder</span>
                    <span>Standar Pelayanan</span>
                </button>
                <button type="button" role="tab" class="lyn-tab-btn" id="tab-btn-skm" data-tab="skm"
                    aria-controls="panel-skm" aria-selected="false">
                    <span class="material-symbols-outlined">analytics</span>
                    <span>Survei Kepuasan (SKM)</span>
                </button>
                <button type="button" role="tab" class="lyn-tab-btn" id="tab-btn-informasi" data-tab="informasi"
                    aria-controls="panel-informasi" aria-selected="false">
                    <span class="material-symbols-outlined">info</span>
                    <span>Informasi Layanan</span>
                </button>
            </nav>

            {{-- ======================================================== --}}
            {{-- TAB 1: MAKLUMAT PELAYANAN (service_type = 1)             --}}
            {{-- ======================================================== --}}
            <div class="lyn-pane aktif" id="panel-maklumat" role="tabpanel" aria-labelledby="tab-btn-maklumat">
                <div class="lyn-section-header">
                    <div class="lyn-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">campaign</span>
                            Maklumat Pelayanan BPKAD
                        </h4>
                        <p>Gambar maklumat ditampilkan pada halaman publik Layanan Maklumat.</p>
                    </div>
                    <div>
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('maklumat') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                    </div>
                </div>

                <form id="formMaklumat" method="POST" action="{{ route('customize.layanan') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="service_type" value="1">
                    <input type="hidden" name="type_file" value="1">
                    @if ($berkala)
                        <input type="hidden" name="id" value="{{ $berkala->id }}">
                    @endif

                    <div class="row g-4">
                        <div class="col-lg-7">
                            <label class="form-label fw-semibold">Pratinjau Gambar Maklumat</label>
                            <div class="lyn-preview-box">
                                <img id="previewMaklumat" class="lyn-preview-img {{ empty($berkala?->url) ? 'd-none' : '' }}"
                                    src="{{ !empty($berkala?->url) ? asset($berkala->url) : '' }}"
                                    alt="Maklumat Pelayanan BPKAD">
                                <div id="placeholderMaklumat" class="lyn-preview-placeholder {{ !empty($berkala?->url) ? 'd-none' : '' }}">
                                    <span class="material-symbols-outlined">image</span>
                                    <span>Belum ada gambar maklumat pelayanan.</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="p-3 bg-light rounded-3 border mb-3">
                                <h6 class="fw-bold mb-2">Unggah Berkas Baru</h6>
                                <p class="small text-muted mb-3">
                                    Pilih gambar maklumat pelayanan format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                                </p>

                                <div class="mb-3">
                                    <label for="inputMaklumat" class="form-label small fw-semibold">Pilih Berkas Gambar</label>
                                    <input type="file" id="inputMaklumat" name="url" class="form-control"
                                        accept="image/jpeg,image/png,image/webp">
                                </div>

                                <div class="adm-catatan mb-3">
                                    <span class="material-symbols-outlined" style="font-size:16px;">info</span>
                                    <span>Gambar yang diunggah akan langsung menggantikan gambar maklumat yang aktif di website.</span>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <x-admin.tombol varian="utama" ikon="save" type="button" id="btn-simpan-maklumat">
                                        Simpan Maklumat
                                    </x-admin.tombol>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 2: STANDAR PELAYANAN (service_type = 2)              --}}
            {{-- ======================================================== --}}
            <div class="lyn-pane" id="panel-standar" role="tabpanel" aria-labelledby="tab-btn-standar">
                <div class="lyn-section-header">
                    <div class="lyn-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">rule_folder</span>
                            Standar Pelayanan (SP)
                        </h4>
                        <p>Daftar standar pelayanan per bidang / unit kerja BPKAD Kota Surakarta.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('sp') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="add" type="button" id="btn-tambah-sp">
                            Tambah Standar Pelayanan
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-sp">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="width: 75px;" class="text-center">Gambar</th>
                                <th style="min-width: 180px;">Bidang / Layanan</th>
                                <th style="width: 140px;">Jenis</th>
                                <th style="min-width: 220px;">Tautan / Berkas</th>
                                <th style="width: 90px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 3: SURVEI KEPUASAN MASYARAKAT (SKM)                  --}}
            {{-- ======================================================== --}}
            <div class="lyn-pane" id="panel-skm" role="tabpanel" aria-labelledby="tab-btn-skm">
                <div class="lyn-section-header">
                    <div class="lyn-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">analytics</span>
                            Survei Kepuasan Masyarakat (SKM)
                        </h4>
                        <p>Kelola infografis laporan survei kepuasan masyarakat tahunan per triwulan.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('skm') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="calendar_add_on" type="button" id="btn-tambah-tahun">
                            Tambah Tahun
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-skm">
                        <thead>
                            <tr>
                                <th style="width: 90px;" class="text-center">Tahun</th>
                                <th style="min-width: 140px;" class="text-center">Triwulan I</th>
                                <th style="min-width: 140px;" class="text-center">Triwulan II</th>
                                <th style="min-width: 140px;" class="text-center">Triwulan III</th>
                                <th style="min-width: 140px;" class="text-center">Triwulan IV</th>
                                <th style="width: 90px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="body-skm">
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                    Memuat data survei kepuasan masyarakat...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 4: INFORMASI LAYANAN (service_type = 5)              --}}
            {{-- ======================================================== --}}
            <div class="lyn-pane" id="panel-informasi" role="tabpanel" aria-labelledby="tab-btn-informasi">
                <div class="lyn-section-header">
                    <div class="lyn-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">info</span>
                            Informasi Layanan BPKAD
                        </h4>
                        <p>Gambar infografis atau panduan alur layanan yang tampil pada halaman Informasi Layanan.</p>
                    </div>
                    <div>
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('informasilayanan') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                    </div>
                </div>

                <form id="formInformasi" method="POST" action="{{ route('customize.layanan') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="service_type" value="5">
                    <input type="hidden" name="type_file" value="1">
                    @if ($layanan)
                        <input type="hidden" name="id" value="{{ $layanan->id }}">
                    @endif

                    <div class="row g-4">
                        <div class="col-lg-7">
                            <label class="form-label fw-semibold">Pratinjau Informasi Layanan</label>
                            <div class="lyn-preview-box">
                                <img id="previewInformasi" class="lyn-preview-img {{ empty($layanan?->url) ? 'd-none' : '' }}"
                                    src="{{ !empty($layanan?->url) ? asset($layanan->url) : '' }}"
                                    alt="Informasi Layanan BPKAD">
                                <div id="placeholderInformasi" class="lyn-preview-placeholder {{ !empty($layanan?->url) ? 'd-none' : '' }}">
                                    <span class="material-symbols-outlined">image</span>
                                    <span>Belum ada gambar informasi layanan.</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="p-3 bg-light rounded-3 border mb-3">
                                <h6 class="fw-bold mb-2">Unggah Berkas Baru</h6>
                                <p class="small text-muted mb-3">
                                    Pilih gambar informasi layanan format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                                </p>

                                <div class="mb-3">
                                    <label for="inputInformasi" class="form-label small fw-semibold">Pilih Berkas Gambar</label>
                                    <input type="file" id="inputInformasi" name="url" class="form-control"
                                        accept="image/jpeg,image/png,image/webp">
                                </div>

                                <div class="adm-catatan mb-3">
                                    <span class="material-symbols-outlined" style="font-size:16px;">info</span>
                                    <span>Gambar yang diunggah akan langsung menggantikan gambar informasi layanan di website.</span>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <x-admin.tombol varian="utama" ikon="save" type="button" id="btn-simpan-informasi">
                                        Simpan Informasi
                                    </x-admin.tombol>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </x-admin.panel>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL TAMBAH / UBAH STANDAR PELAYANAN                     --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalSP" tabindex="-1" aria-labelledby="modalSPJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSPJudul">Tambah Standar Pelayanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formSP" method="POST" action="{{ route('customize.layanan') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="service_type" value="2">
                    <input type="hidden" id="sp-id" name="id" value="">

                    <div class="modal-body p-4">
                        {{-- 1. Bidang / Unit Kerja --}}
                        <div class="mb-3">
                            <label for="sp-sector" class="form-label fw-semibold">Bidang / Unit Kerja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sp-sector" name="sector"
                                placeholder="Contoh: Sekretariat, Bidang Anggaran, dsb." required maxlength="150">
                        </div>

                        {{-- 2. Gambar Kartu Ilustrasi --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                                <label class="form-label fw-semibold mb-0">Gambar Kartu Ilustrasi</label>
                                <span class="text-muted small">Opsional (Maks. 2 MB)</span>
                            </div>
                            <div class="p-3 rounded-3 border bg-light d-flex align-items-center gap-3 flex-wrap flex-sm-nowrap">
                                <div style="width: 88px; height: 60px; border-radius: 8px; overflow: hidden; background: #fff; border: 1px solid var(--adm-garis); flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.06); display: flex; align-items: center; justify-content: center;">
                                    <img id="sp-preview-image-card" src="{{ asset('assets/local/skretariat.png') }}" alt="Pratinjau Kartu" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <label for="sp-image-card" class="adm-tombol adm-tombol--garis adm-tombol--kecil d-inline-flex align-items-center gap-1 mb-1" style="cursor: pointer;">
                                        <span class="material-symbols-outlined" style="font-size: 17px;">upload</span>
                                        <span>Pilih Gambar Kartu...</span>
                                    </label>
                                    <input type="file" id="sp-image-card" name="image_card" class="d-none" accept="image/jpeg,image/png,image/webp">
                                    <div id="sp-image-filename" class="text-truncate text-muted small" style="max-width: 300px; font-size: 12px;">
                                        Format didukung: JPG, PNG, WEBP.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Bentuk Konten (Segmented Toggle / adm-pilihan) --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block mb-1">Bentuk Konten <span class="text-danger">*</span></label>
                            <div class="adm-pilihan d-inline-flex w-100 w-sm-auto justify-content-start" role="radiogroup" aria-label="Bentuk Konten">
                                <input type="radio" name="type_file" id="sp-type-url" value="2" checked>
                                <label for="sp-type-url" class="flex-grow-1 flex-sm-grow-0 justify-content-center">
                                    <span class="material-symbols-outlined">link</span>
                                    Tautan URL
                                </label>

                                <input type="radio" name="type_file" id="sp-type-file" value="1">
                                <label for="sp-type-file" class="flex-grow-1 flex-sm-grow-0 justify-content-center">
                                    <span class="material-symbols-outlined">upload_file</span>
                                    Unggah Berkas
                                </label>
                            </div>
                        </div>

                        {{-- 4. Wadah Tautan URL --}}
                        <div class="mb-3" id="sp-wadah-url">
                            <label for="sp-url" class="form-label fw-semibold">Tautan URL <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <span class="material-symbols-outlined text-muted" style="font-size:18px;">link</span>
                                </span>
                                <input type="url" class="form-control" id="sp-url" name="url"
                                    placeholder="https://drive.google.com/..." maxlength="500">
                                <button class="btn btn-outline-secondary" type="button" id="btn-uji-sp-url" title="Uji buka tautan di tab baru">
                                    <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;">open_in_new</span> Uji
                                </button>
                            </div>
                            <div class="form-text">Pastikan tautan diawali dengan <code>http://</code> atau <code>https://</code>.</div>
                        </div>

                        {{-- 5. Wadah Unggah Berkas --}}
                        <div class="mb-3 d-none" id="sp-wadah-file">
                            <label for="sp-file" class="form-label fw-semibold">Berkas Standar Pelayanan</label>
                            <input type="file" class="form-control" id="sp-file" name="file"
                                accept="application/pdf,image/jpeg,image/png,image/webp">
                            <div class="form-text">Format: PDF, JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            <div id="sp-info-file-lama" class="small text-muted mt-2 p-2 px-3 bg-light rounded border d-none align-items-center justify-content-between">
                                <div>
                                    <span class="material-symbols-outlined text-success" style="font-size:16px;vertical-align:middle;margin-right:2px;">task_alt</span>
                                    Berkas tersimpan: <a href="#" target="_blank" rel="noopener" id="sp-tautan-file-lama" class="fw-semibold text-primary">Lihat Berkas</a>
                                </div>
                                <span class="text-muted small">Kosongkan jika tidak ingin mengubah.</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-sp">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL TAMBAH TAHUN SKM                                   --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalTambahTahun" tabindex="-1" aria-labelledby="modalTambahTahunJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahTahunJudul">Tambah Tahun SKM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formTambahTahun" method="POST" action="{{ route('customize.layanan.masyarakat') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="input-tahun-skm" class="form-label fw-semibold">Pilih Tahun <span class="text-danger">*</span></label>
                            <select class="form-select" id="input-tahun-skm" name="year" required>
                                <option value="">-- Pilih Tahun --</option>
                                @php
                                    $thnSekarang = (int) date('Y');
                                @endphp
                                @for ($th = $thnSekarang + 1; $th >= $thnSekarang - 6; $th--)
                                    <option value="{{ $th }}" {{ $th === $thnSekarang ? 'selected' : '' }}>
                                        {{ $th }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-tahun">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL UNGGAH BERKAS TRIWULAN SKM                          --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalUploadSKM" tabindex="-1" aria-labelledby="modalUploadSKMJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUploadSKMJudul">Unggah Berkas SKM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formUploadSKM" method="POST" action="{{ route('customize.layanan.masyarakat.file') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="skm-upload-id" name="id" value="">
                    <input type="hidden" id="skm-upload-name" name="name" value="">

                    <div class="modal-body">
                        <div class="p-2 px-3 bg-light rounded border mb-3 small">
                            <div><strong>Tahun:</strong> <span id="skm-label-tahun">-</span></div>
                            <div><strong>Periode:</strong> <span id="skm-label-triwulan">-</span></div>
                        </div>

                        <div class="mb-3">
                            <label for="skm-file" class="form-label fw-semibold">Pilih Gambar Infografis <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="skm-file" name="file"
                                accept="image/jpeg,image/png,image/webp" required>
                            <div class="form-text">Format: JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        </div>

                        <div id="skm-preview-box" class="text-center p-2 border rounded bg-light d-none">
                            <img id="skm-preview-img" src="" alt="Pratinjau" style="max-height: 180px; max-width: 100%; object-fit: contain;">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="upload" type="submit" id="btn-submit-upload-skm">Unggah</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('morejs')
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
        integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous"></script>

    <script>
        $(function () {
            const MAKS_FILE_BYTES = 2048 * 1024; // 2 MB
            const modalSPEl = document.getElementById('modalSP');
            const modalSP = bootstrap.Modal.getOrCreateInstance(modalSPEl);
            const modalTahunEl = document.getElementById('modalTambahTahun');
            const modalTahun = bootstrap.Modal.getOrCreateInstance(modalTahunEl);
            const modalUploadSKMEl = document.getElementById('modalUploadSKM');
            const modalUploadSKM = bootstrap.Modal.getOrCreateInstance(modalUploadSKMEl);

            // ========================================================
            // 1. TAB MANAGEMENT
            // ========================================================
            function aktifkanTab(tabId, updateUrl = true) {
                // Map alias jika ada
                if (tabId === 'berkala') tabId = 'maklumat';
                if (tabId === 'sertamerta') tabId = 'standar';
                if (tabId === 'setiapsaat') tabId = 'skm';
                if (tabId === 'infolayanan') tabId = 'informasi';

                if (!$(`#panel-${tabId}`).length) {
                    tabId = 'maklumat';
                }

                $('.lyn-tab-btn').removeClass('aktif').attr('aria-selected', 'false');
                $(`.lyn-tab-btn[data-tab="${tabId}"]`).addClass('aktif').attr('aria-selected', 'true');

                $('.lyn-pane').removeClass('aktif');
                $(`#panel-${tabId}`).addClass('aktif');

                if (updateUrl && history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabId);
                    history.replaceState(null, '', url.toString());
                }

                if (tabId === 'standar' && $.fn.DataTable.isDataTable('#table-sp')) {
                    $('#table-sp').DataTable().columns.adjust().responsive?.recalc();
                }
            }

            $('.lyn-tab-btn').on('click', function () {
                const tab = $(this).data('tab');
                aktifkanTab(tab, true);
            });

            // Baca tab awal dari session flash, hash, atau query params
            const flashTab = @json(session('tab', session('type', '')));
            const urlParams = new URLSearchParams(window.location.search);
            const queryTab = urlParams.get('tab');
            const hashTab = window.location.hash.replace('#', '');
            const initialTab = flashTab || queryTab || hashTab || 'maklumat';
            aktifkanTab(initialTab, false);

            // ========================================================
            // 2. PREVIEW GAMBAR MAKLUMAT & INFORMASI
            // ========================================================
            function bindImagePreview(inputId, previewImgId, placeholderId) {
                $(`#${inputId}`).on('change', function () {
                    const file = this.files?.[0];
                    if (!file) return;

                    if (file.size > MAKS_FILE_BYTES) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran Berkas Terlalu Besar',
                            text: 'Ukuran berkas maksimal 2 MB. Berkas yang Anda pilih: ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.'
                        });
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $(`#${previewImgId}`).attr('src', e.target.result).removeClass('d-none');
                        $(`#${placeholderId}`).addClass('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }

            bindImagePreview('inputMaklumat', 'previewMaklumat', 'placeholderMaklumat');
            bindImagePreview('inputInformasi', 'previewInformasi', 'placeholderInformasi');

            // Konfirmasi simpan Maklumat & Informasi
            $('#btn-simpan-maklumat').on('click', function () {
                Swal.fire({
                    title: 'Simpan Maklumat Pelayanan?',
                    text: 'Perubahan gambar akan langsung tampil di halaman website.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#ff4400'
                }).then(res => {
                    if (res.isConfirmed) $('#formMaklumat').submit();
                });
            });

            $('#btn-simpan-informasi').on('click', function () {
                Swal.fire({
                    title: 'Simpan Informasi Layanan?',
                    text: 'Perubahan gambar akan langsung tampil di halaman website.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#ff4400'
                }).then(res => {
                    if (res.isConfirmed) $('#formInformasi').submit();
                });
            });

            // ========================================================
            // 3. DATATABLES STANDAR PELAYANAN (SP)
            // ========================================================
            const defaultSpCardImg = '{{ asset('assets/local/skretariat.png') }}';

            const dtSP = $('#table-sp').DataTable({
                processing: true,
                serverSide: true,
                ajax: @json(route('customize.layanan.datatable')),
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari standar pelayanan...',
                    emptyTable: 'Belum ada data standar pelayanan.'
                }),
                layout: window.ADM_DT_TATA,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'gambar', name: 'gambar', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'sector', name: 'sector' },
                    { data: 'type_file', name: 'type_file', orderable: false },
                    { data: 'url', name: 'url', orderable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // Toggle Tipe Konten Modal SP (URL vs Berkas)
            function toggleSPType(type) {
                if (type === '1') {
                    $('#sp-wadah-url').addClass('d-none');
                    $('#sp-wadah-file').removeClass('d-none');
                    $('#sp-url').removeAttr('required');
                } else {
                    $('#sp-wadah-url').removeClass('d-none');
                    $('#sp-wadah-file').addClass('d-none');
                    $('#sp-url').attr('required', 'required');
                }
            }

            $('input[name="type_file"]').on('change', function () {
                toggleSPType($(this).val());
            });

            // Uji Tautan URL
            $('#btn-uji-sp-url').on('click', function () {
                const url = $('#sp-url').val().trim();
                if (!url) {
                    Swal.fire({ icon: 'warning', title: 'Tautan Kosong', text: 'Masukkan alamat tautan terlebih dahulu.' });
                    return;
                }
                if (!/^https?:\/\//i.test(url)) {
                    Swal.fire({ icon: 'warning', title: 'Tautan Tidak Valid', text: 'Tautan harus diawali dengan http:// atau https://.' });
                    return;
                }
                window.open(url, '_blank', 'noopener');
            });

            // Preview & validasi gambar kartu SP di klien
            $('#sp-image-card').on('change', function () {
                const file = this.files?.[0];
                if (!file) {
                    $('#sp-image-filename').text('Format didukung: JPG, PNG, WEBP.');
                    return;
                }

                if (file.size > MAKS_FILE_BYTES) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran Gambar Terlalu Besar',
                        text: 'Ukuran gambar kartu maksimal 2 MB. Berkas yang Anda pilih: ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.'
                    });
                    this.value = '';
                    $('#sp-image-filename').text('Format didukung: JPG, PNG, WEBP.');
                    return;
                }

                const sizeKb = (file.size / 1024).toFixed(0);
                const shortName = file.name.length > 28 ? file.name.slice(0, 25) + '...' : file.name;
                $('#sp-image-filename').html(`<span class="text-success fw-semibold">✓ ${shortName} (${sizeKb} KB)</span>`);

                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#sp-preview-image-card').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            });

            // Validasi ukuran berkas SP di klien
            $('#sp-file').on('change', function () {
                const file = this.files?.[0];
                if (file && file.size > MAKS_FILE_BYTES) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran Berkas Terlalu Besar',
                        text: 'Ukuran berkas maksimal 2 MB. Berkas yang dipilih: ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.'
                    });
                    this.value = '';
                }
            });

            // Buka Modal Tambah SP
            $('#btn-tambah-sp').on('click', function () {
                $('#modalSPJudul').text('Tambah Standar Pelayanan');
                $('#formSP')[0].reset();
                $('#sp-id').val('');
                $('#sp-preview-image-card').attr('src', defaultSpCardImg);
                $('#sp-image-card').val('');
                $('#sp-image-filename').text('Format didukung: JPG, PNG, WEBP.');
                $('#sp-type-url').prop('checked', true);
                toggleSPType('2');
                $('#sp-info-file-lama').addClass('d-none');
                $('#sp-tautan-file-lama').attr('href', '#');
                modalSP.show();
            });

            // Buka Modal Ubah SP
            $(document).on('click', '.btn-edit-sp', function () {
                const raw = $(this).attr('data-payload');
                if (!raw) return;
                try {
                    const data = JSON.parse(raw);
                    $('#modalSPJudul').text('Ubah Standar Pelayanan');
                    $('#sp-id').val(data.id);
                    $('#sp-sector').val(data.sector);
                    $('#sp-preview-image-card').attr('src', data.image_url || defaultSpCardImg);
                    $('#sp-image-card').val('');
                    if (data.custom_image) {
                        $('#sp-image-filename').html('<span class="text-primary">Gambar kustom aktif. Pilih berkas baru untuk mengganti.</span>');
                    } else {
                        $('#sp-image-filename').text('Menggunakan ilustrasi bawaan. Pilih berkas untuk mengganti.');
                    }

                    const type = String(data.type_file || '2');
                    $(`input[name="type_file"][value="${type}"]`).prop('checked', true);
                    toggleSPType(type);

                    if (type === '2') {
                        $('#sp-url').val(data.url);
                        $('#sp-info-file-lama').addClass('d-none');
                    } else {
                        $('#sp-url').val('');
                        if (data.url) {
                            $('#sp-info-file-lama').removeClass('d-none');
                            $('#sp-tautan-file-lama').attr('href', data.url);
                        } else {
                            $('#sp-info-file-lama').addClass('d-none');
                        }
                    }
                    modalSP.show();
                } catch (e) {
                    console.error('Gagal membaca data SP', e);
                }
            });

            // Submit Form SP via AJAX
            $('#formSP').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-simpan-sp');
                btn.prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route('customize.layanan') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalSP.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Standar Pelayanan berhasil disimpan.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        dtSP.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menyimpan Standar Pelayanan.';
                        if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: msg });
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            // Hapus Standar Pelayanan
            $(document).on('click', '.btn-delete-sp', function () {
                const id = $(this).data('id');
                const sector = $(this).data('sector');

                Swal.fire({
                    title: 'Hapus Standar Pelayanan?',
                    html: `Data untuk <strong>${sector}</strong> beserta berkas fisiknya akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: '{{ route('customize.service.delete') }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: id
                            },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Standar Pelayanan berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                });
                                dtSP.ajax.reload(null, false);
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus data.';
                                if (xhr.responseJSON?.message) {
                                    msg = xhr.responseJSON.message;
                                }
                                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                            }
                        });
                    }
                });
            });

            // ========================================================
            // 4. SURVEI KEPUASAN MASYARAKAT (SKM)
            // ========================================================
            const triwulanNames = {
                quarter_1: 'Triwulan I',
                quarter_2: 'Triwulan II',
                quarter_3: 'Triwulan III',
                quarter_4: 'Triwulan IV'
            };

            function muatDataSKM() {
                const tbody = $('#body-skm');
                $.ajax({
                    url: '{{ route('customize.layanan.masyarakat') }}',
                    type: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        tbody.empty();
                        if (!res || !res.length) {
                            tbody.html(`
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="adm-kosong my-2">
                                            <span class="material-symbols-outlined text-muted" style="font-size:36px;">folder_off</span>
                                            <p class="text-muted fw-semibold mt-1 mb-0">Belum ada data tahun Survei Kepuasan Masyarakat.</p>
                                            <small class="text-muted">Klik tombol "Tambah Tahun" di atas untuk menambahkan tahun laporan.</small>
                                        </div>
                                    </td>
                                </tr>
                            `);
                            return;
                        }

                        res.forEach(item => {
                            let qCols = '';
                            ['quarter_1', 'quarter_2', 'quarter_3', 'quarter_4'].forEach((qKey, idx) => {
                                const qLabel = `Triwulan ${['I', 'II', 'III', 'IV'][idx]}`;
                                const filePath = item[qKey];

                                if (filePath) {
                                    qCols += `
                                        <td class="text-center align-middle">
                                            <div class="lyn-skm-quarter mx-auto">
                                                <a href="${filePath}" target="_blank" rel="noopener" title="Lihat Berkas ${qLabel}">
                                                    <img src="${filePath}" alt="${qLabel}" class="lyn-skm-thumb">
                                                </a>
                                                <div class="lyn-skm-actions">
                                                    <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-upload-skm"
                                                        data-id="${item.id}" data-year="${item.year}" data-name="${qKey}" data-label="${qLabel}"
                                                        title="Ganti Berkas ${qLabel}">
                                                        <span class="material-symbols-outlined">edit</span>
                                                    </button>
                                                    <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-delete-skm-file"
                                                        data-id="${item.id}" data-year="${item.year}" data-name="${qKey}" data-label="${qLabel}"
                                                        title="Hapus Berkas ${qLabel}">
                                                        <span class="material-symbols-outlined">delete</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    `;
                                } else {
                                    qCols += `
                                        <td class="text-center align-middle">
                                            <div class="lyn-skm-quarter mx-auto">
                                                <div class="lyn-skm-kosong" title="Belum ada berkas">
                                                    <span class="material-symbols-outlined">hide_image</span>
                                                </div>
                                                <div class="lyn-skm-actions">
                                                    <button type="button" class="adm-tombol adm-tombol--garis adm-tombol--kecil btn-upload-skm"
                                                        data-id="${item.id}" data-year="${item.year}" data-name="${qKey}" data-label="${qLabel}">
                                                        <span class="material-symbols-outlined" style="font-size:16px;">upload</span> Unggah
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    `;
                                }
                            });

                            tbody.append(`
                                <tr>
                                    <td class="text-center align-middle fw-bold text-dark fs-6">${item.year}</td>
                                    ${qCols}
                                    <td class="text-center align-middle">
                                        <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-delete-skm-year"
                                            data-id="${item.id}" data-year="${item.year}" title="Hapus Tahun ${item.year}">
                                            <span class="material-symbols-outlined">delete_sweep</span>
                                        </button>
                                    </td>
                                </tr>
                            `);
                        });
                    },
                    error: function () {
                        tbody.html(`
                            <tr>
                                <td colspan="6" class="text-center py-4 text-danger">
                                    Gagal memuat data SKM. Silakan muat ulang halaman.
                                </td>
                            </tr>
                        `);
                    }
                });
            }

            // Muat SKM saat tab aktif
            muatDataSKM();

            // Buka Modal Tambah Tahun
            $('#btn-tambah-tahun').on('click', function () {
                $('#formTambahTahun')[0].reset();
                modalTahun.show();
            });

            // Submit Tambah Tahun
            $('#formTambahTahun').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-simpan-tahun');
                btn.prop('disabled', true);

                $.ajax({
                    url: '{{ route('customize.layanan.masyarakat') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalTahun.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Tahun berhasil ditambahkan.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        muatDataSKM();
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menambahkan tahun.';
                        if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            // Buka Modal Unggah Berkas SKM
            $(document).on('click', '.btn-upload-skm', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');
                const name = $(this).data('name');
                const label = $(this).data('label');

                $('#skm-upload-id').val(id);
                $('#skm-upload-name').val(name);
                $('#skm-label-tahun').text(year);
                $('#skm-label-triwulan').text(label);
                $('#skm-file').val('');
                $('#skm-preview-box').addClass('d-none');
                $('#skm-preview-img').attr('src', '');

                modalUploadSKM.show();
            });

            // Pratinjau berkas SKM yang dipilih
            $('#skm-file').on('change', function () {
                const file = this.files?.[0];
                if (!file) return;

                if (file.size > MAKS_FILE_BYTES) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran Berkas Terlalu Besar',
                        text: 'Ukuran gambar maksimal 2 MB. Berkas yang dipilih: ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.'
                    });
                    this.value = '';
                    $('#skm-preview-box').addClass('d-none');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#skm-preview-img').attr('src', e.target.result);
                    $('#skm-preview-box').removeClass('d-none');
                };
                reader.readAsDataURL(file);
            });

            // Submit Unggah Berkas SKM
            $('#formUploadSKM').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-upload-skm');
                btn.prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route('customize.layanan.masyarakat.file') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalUploadSKM.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Berkas SKM berhasil diunggah.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        muatDataSKM();
                    },
                    error: function (xhr) {
                        let msg = 'Gagal mengunggah berkas.';
                        if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            // Hapus Satu Berkas Triwulan SKM
            $(document).on('click', '.btn-delete-skm-file', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');
                const name = $(this).data('name');
                const label = $(this).data('label');

                Swal.fire({
                    title: 'Hapus Berkas?',
                    html: `Berkas untuk <strong>${label} Tahun ${year}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: '{{ route('customize.layanan.masyarakat.delete') }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: id,
                                name: name
                            },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Berkas berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                });
                                muatDataSKM();
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus berkas.';
                                if (xhr.responseJSON?.message) {
                                    msg = xhr.responseJSON.message;
                                }
                                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                            }
                        });
                    }
                });
            });

            // Hapus Seluruh Tahun SKM
            $(document).on('click', '.btn-delete-skm-year', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');

                Swal.fire({
                    title: `Hapus Tahun ${year}?`,
                    html: `Seluruh data dan berkas triwulan pada tahun <strong>${year}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus Seluruh Tahun',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: '{{ route('customize.layanan.masyarakat.delete') }}',
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                id: id
                            },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data tahun berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                });
                                muatDataSKM();
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus tahun.';
                                if (xhr.responseJSON?.message) {
                                    msg = xhr.responseJSON.message;
                                }
                                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
