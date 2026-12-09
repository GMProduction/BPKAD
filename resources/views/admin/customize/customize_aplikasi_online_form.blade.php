@extends('admin.customize.base')

@section('judul', ($data ? 'Ubah' : 'Tambah') . ' Aplikasi Online')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .app-form-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        .app-kartu {
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
        }

        .app-kartu__judul {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 600;
            color: var(--adm-teks);
            margin: 0 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--adm-garis-2);
        }

        .app-kartu__judul .material-symbols-outlined {
            font-size: 20px;
            color: var(--adm-aksen);
        }

        .app-preview-box {
            width: 140px;
            height: 140px;
            border-radius: 14px;
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            position: relative;
            overflow: hidden;
            transition: all .2s ease;
        }

        .app-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }

        .app-preview-box .material-symbols-outlined {
            font-size: 48px;
            color: #cbd5e1;
        }

        .app-upload-btn {
            position: relative;
            display: block;
            text-align: center;
        }

        .app-upload-btn input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .app-input-link {
            display: flex;
            gap: 8px;
        }

        .app-input-link input {
            flex: 1;
        }

        @media (max-width: 992px) {
            .app-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <form action="{{ route('customize.aplikasi.online.form', $data ? ['q' => $data->id] : []) }}"
              method="POST"
              enctype="multipart/form-data"
              id="form-app">
            @csrf

            <x-admin.panel :judul="($data ? 'Ubah' : 'Tambah') . ' Aplikasi Online'" ikon="apps"
                deskripsi="Isi informasi nama aplikasi, tautan web resmi, deskripsi singkat, dan unggah logo aplikasi.">
                <x-slot:aksi>
                    <x-admin.tombol varian="garis" ikon="arrow_back" href="{{ route('customize.aplikasi.online') }}">
                        Kembali
                    </x-admin.tombol>
                    <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-atas">
                        {{ $data ? 'Simpan Perubahan' : 'Tambah Aplikasi' }}
                    </x-admin.tombol>
                </x-slot:aksi>

                <div class="app-form-grid">
                    {{-- Kolom Kiri: Form Informasi --}}
                    <div>
                        <div class="app-kartu">
                            <h3 class="app-kartu__judul">
                                <span class="material-symbols-outlined" aria-hidden="true">description</span>
                                <span>Informasi Aplikasi</span>
                            </h3>

                            {{-- Nama Aplikasi --}}
                            <div class="mb-3">
                                <label for="app-name" class="form-label fw-semibold">
                                    Nama Aplikasi <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="app-name"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $data->name ?? '') }}"
                                       placeholder="Contoh: SIPERON, HIBAH ONLINE, SINTA"
                                       maxlength="150"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Nama resmi aplikasi daring atau sistem informasi.</div>
                            </div>

                            {{-- URL Aplikasi --}}
                            <div class="mb-3">
                                <label for="app-url" class="form-label fw-semibold">
                                    Tautan / URL Aplikasi <span class="text-danger">*</span>
                                </label>
                                <div class="app-input-link">
                                    <input type="url"
                                           id="app-url"
                                           name="url"
                                           class="form-control @error('url') is-invalid @enderror"
                                           value="{{ old('url', $data->url ?? '') }}"
                                           placeholder="https://..."
                                           maxlength="500"
                                           required>
                                    <button type="button" class="adm-tombol adm-tombol--garis text-nowrap" id="btn-uji-link">
                                        <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                        <span>Uji Tautan</span>
                                    </button>
                                </div>
                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Harus diawali dengan https:// atau http://</div>
                            </div>

                            {{-- Deskripsi Pendek --}}
                            <div class="mb-3">
                                <label for="short-desc" class="form-label fw-semibold">
                                    Deskripsi Pendek / Tagline <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="short-desc"
                                       name="short_description"
                                       class="form-control @error('short_description') is-invalid @enderror"
                                       value="{{ old('short_description', $data->short_description ?? '') }}"
                                       placeholder="Contoh: Sistem Informasi Pelayanan Pajak Daerah Online"
                                       maxlength="255"
                                       required>
                                @error('short_description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Keterangan singkat satu baris yang tampil di bawah nama aplikasi.</div>
                            </div>

                            {{-- Deskripsi Lengkap --}}
                            <div class="mb-0">
                                <label for="long-desc" class="form-label fw-semibold">
                                    Deskripsi Lengkap <span class="text-danger">*</span>
                                </label>
                                <textarea id="long-desc"
                                          name="description"
                                          rows="5"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Uraikan fungsi dan kegunaan aplikasi secara lengkap..."
                                          maxlength="2000"
                                          required>{{ old('description', $data->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Penjelasan lengkap fungsi aplikasi bagi masyarakat atau pegawai.</div>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Upload Logo & Tombol Simpan --}}
                    <div>
                        {{-- Kartu Upload Logo --}}
                        <div class="app-kartu text-center">
                            <h3 class="app-kartu__judul justify-content-center">
                                <span class="material-symbols-outlined" aria-hidden="true">image</span>
                                <span>Logo / Icon Aplikasi</span>
                            </h3>

                            <div class="app-preview-box" id="preview-box">
                                @if ($data && $data->image)
                                    <img id="img-preview" src="{{ asset(ltrim($data->image, '/')) }}" alt="Preview Logo">
                                @else
                                    <div id="placeholder-icon">
                                        <span class="material-symbols-outlined" aria-hidden="true">apps</span>
                                    </div>
                                    <img id="img-preview" src="" alt="Preview Logo" style="display:none;">
                                @endif
                            </div>

                            <div class="app-upload-btn">
                                <button type="button" class="adm-tombol adm-tombol--garis w-100">
                                    <span class="material-symbols-outlined" aria-hidden="true">upload_file</span>
                                    <span id="label-upload">{{ $data && $data->image ? 'Ganti Logo' : 'Pilih Logo' }}</span>
                                </button>
                                <input type="file"
                                       id="input-icon"
                                       name="icon"
                                       accept="image/jpeg,image/png,image/webp,image/jpg"
                                       {{ $data ? '' : 'required' }}>
                            </div>

                            @error('icon')
                                <div class="invalid-feedback d-block text-start mt-2">{{ $message }}</div>
                            @enderror

                            <div class="form-text mt-2 text-muted" style="font-size: 12px;">
                                Format: JPG, PNG, WEBP<br>Maksimal 2 MB &middot; Rasio kotak (1:1) disarankan
                            </div>
                        </div>

                        {{-- Kartu Tombol Simpan --}}
                        <div class="app-kartu">
                            <x-admin.tombol varian="utama" ikon="save" type="submit" class="w-100 mb-2" id="btn-simpan-bawah">
                                {{ $data ? 'Simpan Perubahan' : 'Tambah Aplikasi' }}
                            </x-admin.tombol>
                            <x-admin.tombol varian="garis" ikon="close" href="{{ route('customize.aplikasi.online') }}" class="w-100">
                                Batal
                            </x-admin.tombol>
                        </div>
                    </div>
                </div>
            </x-admin.panel>
        </form>
    </div>
@endsection

@section('morejs')
    <script>
        $(function() {
            const MAKS_BYTE = 2048 * 1024; // 2 MB

            // Uji Tautan di Tab Baru
            $('#btn-uji-link').on('click', function() {
                const url = $('#app-url').val().trim();
                if (!url) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tautan Kosong',
                        text: 'Silakan isi kolom URL terlebih dahulu sebelum menguji tautan.'
                    });
                    return;
                }

                if (!/^https?:\/\//i.test(url)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tautan Tidak Valid',
                        text: 'URL harus diawali dengan http:// atau https://'
                    });
                    return;
                }

                window.open(url, '_blank', 'noopener,noreferrer');
            });

            // Pratinjau Logo & Validasi Ukuran File Klien
            $('#input-icon').on('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
                if (!validTypes.includes(file.type.toLowerCase())) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format Tidak Didukung',
                        text: 'Silakan pilih file gambar dengan format JPG, JPEG, PNG, atau WEBP.'
                    });
                    $(this).val('');
                    return;
                }

                if (file.size > MAKS_BYTE) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran Terlalu Besar',
                        text: `Ukuran file ${(file.size / 1048576).toFixed(2)} MB melebihi batas maksimal 2 MB.`
                    });
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(evt) {
                    $('#img-preview').attr('src', evt.target.result).show();
                    $('#placeholder-icon').hide();
                    $('#label-upload').text('Ganti Logo');
                };
                reader.readAsDataURL(file);
            });

            // Loading state saat simpan
            $('#form-app').on('submit', function() {
                $('#btn-simpan-atas, #btn-simpan-bawah').prop('disabled', true).html(`
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Menyimpan...
                `);
            });
        });
    </script>
@endsection
