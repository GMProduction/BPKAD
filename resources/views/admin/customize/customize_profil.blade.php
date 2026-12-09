@extends('admin.customize.base')

@section('css')
    <link href="{{ asset('js/admin/summernote-bs5.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/admin/summernote-bs5.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ==========================================================================
           Halaman Kustomisasi Profil (prefix: prf-)
           Sesuai AGENTS.md: putih bersih, aksen oranye, tanpa border-left tebal.
           ========================================================================== */

        .prf-kontainer {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ---------- Kartu Bagian ---------- */
        .prf-kartu {
            background: #fff;
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .03);
        }

        .prf-kartu__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 18px;
            background: var(--adm-latar, #f8fafc);
            border-bottom: 1px solid var(--adm-garis-2, #e2e8f0);
        }

        .prf-kartu__judul {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14.5px;
            font-weight: 600;
            color: var(--adm-teks, #1e293b);
        }

        .prf-kartu__judul .material-symbols-outlined {
            font-size: 20px;
            color: var(--adm-aksen, #ff4400);
        }

        .prf-kartu__tautan-publik {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--adm-teks-2, #64748b);
            text-decoration: none;
            padding: 3px 10px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            transition: all .15s ease;
        }

        .prf-kartu__tautan-publik:hover {
            color: var(--adm-aksen, #ff4400);
            border-color: var(--adm-aksen, #ff4400);
        }

        .prf-kartu__isi {
            padding: 20px 18px;
        }

        /* Form elemen */
        .prf-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--adm-teks, #1e293b);
            margin-bottom: 6px;
        }

        .prf-label__wajib {
            color: #dc2626;
            margin-left: 2px;
        }

        .prf-bantuan {
            font-size: 12.5px;
            color: var(--adm-teks-2, #64748b);
            margin-top: 4px;
        }

        /* Summernote styling override */
        .note-editor.note-frame {
            border: 1px solid var(--adm-garis-2, #cbd5e1);
            border-radius: 10px;
            overflow: hidden;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .note-editor.note-frame .note-editable {
            line-height: 1.75;
            font-size: 14px;
            color: #1e293b;
            padding: 14px 16px;
        }

        .note-editor.note-frame:focus-within {
            border-color: var(--adm-aksen, #ff4400);
            box-shadow: 0 0 0 3px rgba(255, 68, 0, .12);
        }

        .note-toolbar {
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 6px 10px !important;
        }

        .note-btn {
            background: #fff !important;
            border: 1px solid #e2e8f0 !important;
            color: #334155 !important;
            border-radius: 6px !important;
            padding: 4px 8px !important;
            font-size: 12px !important;
        }

        .note-btn:hover {
            background: #f1f5f9 !important;
            color: var(--adm-aksen, #ff4400) !important;
        }

        /* ---------- Area Struktur Organisasi ---------- */
        .prf-struktur-box {
            display: grid;
            grid-template-columns: minmax(260px, 1fr) 1.2fr;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .prf-struktur-box {
                grid-template-columns: 1fr;
            }
        }

        .prf-struktur-pratinjau {
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            border-radius: 10px;
            background: var(--adm-latar, #f8fafc);
            padding: 12px;
            text-align: center;
        }

        .prf-struktur-gambar {
            max-width: 100%;
            max-height: 240px;
            object-fit: contain;
            border-radius: 6px;
            background: #fff;
            border: 1px solid #e2e8f0;
        }

        .prf-struktur-kosong {
            padding: 32px 16px;
            color: var(--adm-teks-2, #64748b);
            font-size: 13px;
        }

        .prf-struktur-kosong .material-symbols-outlined {
            font-size: 40px;
            color: #cbd5e1;
            display: block;
            margin-bottom: 8px;
        }

        .prf-struktur-aksi-gambar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .prf-upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 24px 16px;
            text-align: center;
            background: #fff;
            cursor: pointer;
            transition: all .15s ease;
        }

        .prf-upload-area:hover,
        .prf-upload-area.dragover {
            border-color: var(--adm-aksen, #ff4400);
            background: var(--adm-aksen-lembut, #fff1ea);
        }

        .prf-upload-ikon {
            font-size: 36px;
            color: var(--adm-aksen, #ff4400);
            display: block;
            margin-bottom: 6px;
        }

        .prf-upload-judul {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--adm-teks, #1e293b);
            display: block;
        }

        .prf-upload-ket {
            font-size: 12px;
            color: var(--adm-teks-2, #64748b);
            margin-top: 2px;
            display: block;
        }

        /* URL Input Group */
        .prf-url-group {
            display: flex;
            gap: 8px;
        }

        .prf-url-input {
            flex: 1;
            border: 1px solid var(--adm-garis-2, #cbd5e1);
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 14px;
            color: var(--adm-teks, #1e293b);
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .prf-url-input:focus {
            outline: none;
            border-color: var(--adm-aksen, #ff4400);
            box-shadow: 0 0 0 3px rgba(255, 68, 0, .12);
        }

        .prf-aksi-bawah {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid var(--adm-garis-2, #e2e8f0);
        }
    </style>
@endsection

@section('content-customize')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman">
        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Profil BPKAD" ikon="account_balance"
            deskripsi="Kelola visi, misi, motto, bagan struktur organisasi, dan tautan SK Pengelola Website BPKAD Kota Surakarta.">
            <x-slot:aksi>
                <div class="dropdown d-inline-block">
                    <button class="adm-tombol adm-tombol--garis dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                        Lihat di Website
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="{{ route('visimisi') }}" target="_blank" rel="noopener">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:18px">flag</span> Visi &amp; Misi
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('motto') }}" target="_blank" rel="noopener">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:18px">format_quote</span> Motto Organisasi
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('structure') }}" target="_blank" rel="noopener">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:18px">account_tree</span> Struktur Organisasi
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('skpengelolawebsite') }}" target="_blank" rel="noopener">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:18px">description</span> SK Pengelola Website
                        </a></li>
                    </ul>
                </div>

                <x-admin.tombol varian="utama" ikon="save" type="submit" form="form-profil" id="prf-btn-simpan-atas">
                    Simpan Perubahan
                </x-admin.tombol>
            </x-slot:aksi>

            <form method="POST" action="{{ route('customize.profile.simpan') }}" enctype="multipart/form-data" id="form-profil">
                @csrf

                <div class="prf-kontainer">

                    {{-- 1. Visi & Misi --}}
                    <div class="prf-kartu">
                        <div class="prf-kartu__header">
                            <span class="prf-kartu__judul">
                                <span class="material-symbols-outlined">flag</span>
                                Visi &amp; Misi BPKAD
                            </span>
                            <a href="{{ route('visimisi') }}" target="_blank" rel="noopener" class="prf-kartu__tautan-publik"
                                title="Buka halaman Visi & Misi di tab baru">
                                <span>Lihat halaman publik</span>
                                <span class="material-symbols-outlined" style="font-size: 15px;">open_in_new</span>
                            </a>
                        </div>
                        <div class="prf-kartu__isi">
                            <div class="mb-4">
                                <label for="visi-text" class="prf-label">
                                    Visi BPKAD <span class="prf-label__wajib">*</span>
                                </label>
                                <textarea name="vision" id="visi-text" class="form-control" required>{{ old('vision', $data->vision ?? '') }}</textarea>
                                <span class="prf-bantuan">Visi pembangunan kota/daerah yang diemban oleh BPKAD Kota Surakarta.</span>
                            </div>

                            <div>
                                <label for="misi-text" class="prf-label">
                                    Misi BPKAD <span class="prf-label__wajib">*</span>
                                </label>
                                <textarea name="mission" id="misi-text" class="form-control" required>{{ old('mission', $data->mission ?? '') }}</textarea>
                                <span class="prf-bantuan">Poin-poin misi strategis BPKAD (dapat menggunakan penomoran atau daftar poin).</span>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Motto Organisasi --}}
                    <div class="prf-kartu">
                        <div class="prf-kartu__header">
                            <span class="prf-kartu__judul">
                                <span class="material-symbols-outlined">format_quote</span>
                                Motto Organisasi
                            </span>
                            <a href="{{ route('motto') }}" target="_blank" rel="noopener" class="prf-kartu__tautan-publik"
                                title="Buka halaman Motto di tab baru">
                                <span>Lihat halaman publik</span>
                                <span class="material-symbols-outlined" style="font-size: 15px;">open_in_new</span>
                            </a>
                        </div>
                        <div class="prf-kartu__isi">
                            <div>
                                <label for="motto-text" class="prf-label">
                                    Teks Motto BPKAD <span class="prf-label__wajib">*</span>
                                </label>
                                <textarea name="motto" id="motto-text" class="form-control" required>{{ old('motto', $data->motto ?? '') }}</textarea>
                                <span class="prf-bantuan">Motto pelayanan dan nilai integritas kerja BPKAD Kota Surakarta.</span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Bagan Struktur Organisasi --}}
                    <div class="prf-kartu">
                        <div class="prf-kartu__header">
                            <span class="prf-kartu__judul">
                                <span class="material-symbols-outlined">account_tree</span>
                                Bagan Struktur Organisasi
                            </span>
                            <a href="{{ route('structure') }}" target="_blank" rel="noopener" class="prf-kartu__tautan-publik"
                                title="Buka halaman Struktur Organisasi di tab baru">
                                <span>Lihat halaman publik</span>
                                <span class="material-symbols-outlined" style="font-size: 15px;">open_in_new</span>
                            </a>
                        </div>
                        <div class="prf-kartu__isi">
                            <div class="prf-struktur-box">
                                {{-- Kotak Pratinjau Gambar --}}
                                <div class="prf-struktur-pratinjau">
                                    <div id="prf-area-gambar">
                                        @if ($data && $data->structure)
                                            <img src="{{ asset($data->structure) }}" id="prf-preview-img"
                                                alt="Bagan Struktur Organisasi" class="prf-struktur-gambar">
                                            <div class="prf-struktur-aksi-gambar">
                                                <a href="{{ asset($data->structure) }}" target="_blank" rel="noopener"
                                                    class="btn btn-sm btn-outline-secondary" style="font-size: 12px;">
                                                    <span class="material-symbols-outlined align-middle" style="font-size:15px">zoom_in</span> Buka Ukuran Penuh
                                                </a>
                                                <label class="btn btn-sm btn-outline-danger" style="font-size: 12px; cursor: pointer;">
                                                    <input type="checkbox" name="hapus_structure" value="1" id="prf-chk-hapus" class="me-1">
                                                    Hapus Gambar
                                                </label>
                                            </div>
                                        @else
                                            <div class="prf-struktur-kosong" id="prf-kosong-placeholder">
                                                <span class="material-symbols-outlined">image_not_supported</span>
                                                <span>Belum ada gambar bagan struktur organisasi</span>
                                            </div>
                                            <img src="" id="prf-preview-img" alt="Pratinjau Gambar Baru"
                                                class="prf-struktur-gambar d-none">
                                        @endif
                                    </div>
                                    <div id="prf-info-file-baru" class="mt-2 text-success small d-none font-medium"></div>
                                </div>

                                {{-- Area Unggah --}}
                                <div>
                                    <label class="prf-label">Unggah Bagan Struktur Baru</label>
                                    <label for="prf-input-file" class="prf-upload-area w-100" id="prf-dropzone">
                                        <span class="material-symbols-outlined prf-upload-ikon">cloud_upload</span>
                                        <span class="prf-upload-judul">Klik untuk memilih gambar atau seret ke sini</span>
                                        <span class="prf-upload-ket">Format: JPG, JPEG, PNG, atau WEBP &middot; Maksimal 2 MB</span>
                                    </label>
                                    <input type="file" name="structure" id="prf-input-file"
                                        accept="image/jpeg,image/png,image/webp" class="d-none">

                                    <div class="alert alert-light border small mt-3 text-muted">
                                        <span class="material-symbols-outlined align-middle me-1" style="font-size: 16px; color: var(--adm-aksen)">info</span>
                                        Gambar struktur yang diunggah akan menggantikan bagan sebelumnya dan otomatis ditampilkan di halaman <strong>Profil &rarr; Struktur Organisasi</strong>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. SK Pengelola Website --}}
                    <div class="prf-kartu">
                        <div class="prf-kartu__header">
                            <span class="prf-kartu__judul">
                                <span class="material-symbols-outlined">description</span>
                                Dokumen SK Pengelola Website
                            </span>
                            <a href="{{ route('skpengelolawebsite') }}" target="_blank" rel="noopener" class="prf-kartu__tautan-publik"
                                title="Buka halaman SK Pengelola Website di tab baru">
                                <span>Lihat halaman publik</span>
                                <span class="material-symbols-outlined" style="font-size: 15px;">open_in_new</span>
                            </a>
                        </div>
                        <div class="prf-kartu__isi">
                            <label for="skpengelolaweb" class="prf-label">Tautan Dokumen SK Pengelola Website (PDF / Sematan)</label>
                            <div class="prf-url-group">
                                <input type="url" id="skpengelolaweb" name="url"
                                    value="{{ old('url', $data->url ?? '') }}" class="prf-url-input"
                                    placeholder="https://contoh.surakarta.go.id/dokumen-sk.pdf">
                                <button type="button" class="btn btn-outline-secondary" id="prf-btn-uji-url"
                                    title="Uji buka tautan di tab baru" style="border-radius: 10px;">
                                    <span class="material-symbols-outlined align-middle" style="font-size: 18px">open_in_new</span>
                                    Uji Tautan
                                </button>
                            </div>
                            <span class="prf-bantuan">
                                Masukkan tautan lengkap diawali <code>https://</code> atau <code>http://</code>. Tautan ini akan disematkan pada halaman SK Pengelola Website.
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Aksi Bawah --}}
                    <div class="prf-aksi-bawah">
                        <x-admin.tombol varian="utama" ikon="save" type="submit" form="form-profil" id="prf-btn-simpan-bawah">
                            Simpan Perubahan
                        </x-admin.tombol>
                    </div>

                </div>
            </form>
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script>
        $(function() {
            'use strict';

            // Inisialisasi Summernote dengan toolbar standar yang rapi
            const summernoteConfig = {
                tabsize: 2,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ],
                lang: 'id-ID'
            };

            $('#visi-text').summernote(Object.assign({}, summernoteConfig, {
                placeholder: 'Tuliskan Visi BPKAD Kota Surakarta...',
                height: 140,
                minHeight: 110
            }));

            $('#misi-text').summernote(Object.assign({}, summernoteConfig, {
                placeholder: 'Tuliskan Misi BPKAD Kota Surakarta...',
                height: 260,
                minHeight: 180
            }));

            $('#motto-text').summernote(Object.assign({}, summernoteConfig, {
                placeholder: 'Tuliskan Motto Pelayanan BPKAD Kota Surakarta...',
                height: 360,
                minHeight: 260
            }));

            // Pratinjau gambar struktur saat memilih file
            const fileInput = document.getElementById('prf-input-file');
            const previewImg = document.getElementById('prf-preview-img');
            const infoFileBaru = document.getElementById('prf-info-file-baru');
            const kosongPlaceholder = document.getElementById('prf-kosong-placeholder');
            const chkHapus = document.getElementById('prf-chk-hapus');

            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;

                    // Validasi batas ukuran 2 MB di klien
                    const maksBytes = 2 * 1024 * 1024;
                    if (file.size > maksBytes) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran file terlalu besar',
                            text: 'Ukuran gambar ' + (file.size / (1024 * 1024)).toFixed(2) + ' MB melebihi batas maksimal 2 MB.'
                        });
                        fileInput.value = '';
                        return;
                    }

                    const objectUrl = URL.createObjectURL(file);
                    if (previewImg) {
                        previewImg.src = objectUrl;
                        previewImg.classList.remove('d-none');
                    }
                    if (kosongPlaceholder) {
                        kosongPlaceholder.classList.add('d-none');
                    }
                    if (infoFileBaru) {
                        infoFileBaru.textContent = 'File baru dipilih: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                        infoFileBaru.classList.remove('d-none');
                    }
                    if (chkHapus) {
                        chkHapus.checked = false;
                    }
                });
            }

            // Drag and drop pada area unggah
            const dropzone = document.getElementById('prf-dropzone');
            if (dropzone && fileInput) {
                ['dragenter', 'dragover'].forEach(evt => {
                    dropzone.addEventListener(evt, e => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.add('dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(evt => {
                    dropzone.addEventListener(evt, e => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.remove('dragover');
                    });
                });

                dropzone.addEventListener('drop', e => {
                    if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                        fileInput.files = e.dataTransfer.files;
                        fileInput.dispatchEvent(new Event('change'));
                    }
                });
            }

            // Uji buka tautan URL SK Pengelola
            const btnUji = document.getElementById('prf-btn-uji-url');
            const urlInput = document.getElementById('skpengelolaweb');
            if (btnUji && urlInput) {
                btnUji.addEventListener('click', function() {
                    const val = urlInput.value.trim();
                    if (!val) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Tautan belum diisi',
                            text: 'Ketikkan alamat URL terlebih dahulu untuk menguji tautan.'
                        });
                        urlInput.focus();
                        return;
                    }
                    if (!/^https?:\/\//i.test(val)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Format URL tidak valid',
                            text: 'Alamat tautan harus diawali dengan http:// atau https://'
                        });
                        urlInput.focus();
                        return;
                    }
                    window.open(val, '_blank', 'noopener,noreferrer');
                });
            }

            // Form submit handling: proteksi double-submit & loading state
            const form = document.getElementById('form-profil');
            const btnSimpanAtas = document.getElementById('prf-btn-simpan-atas');
            const btnSimpanBawah = document.getElementById('prf-btn-simpan-bawah');

            if (form) {
                form.addEventListener('submit', function(e) {
                    const visiVal = ($('#visi-text').summernote('code') || '').replace(/<[^>]*>/g, '').trim();
                    const misiVal = ($('#misi-text').summernote('code') || '').replace(/<[^>]*>/g, '').trim();
                    const mottoVal = ($('#motto-text').summernote('code') || '').replace(/<[^>]*>/g, '').trim();

                    if (!visiVal) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Visi BPKAD wajib diisi', text: 'Silakan isi visi organisasi.' });
                        $('#visi-text').summernote('focus');
                        return;
                    }
                    if (!misiVal) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Misi BPKAD wajib diisi', text: 'Silakan isi misi organisasi.' });
                        $('#misi-text').summernote('focus');
                        return;
                    }
                    if (!mottoVal) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Motto BPKAD wajib diisi', text: 'Silakan isi motto organisasi.' });
                        $('#motto-text').summernote('focus');
                        return;
                    }

                    if (btnSimpanAtas) {
                        btnSimpanAtas.disabled = true;
                        btnSimpanAtas.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                    }
                    if (btnSimpanBawah) {
                        btnSimpanBawah.disabled = true;
                        btnSimpanBawah.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                    }
                });
            }
        });
    </script>
@endsection
