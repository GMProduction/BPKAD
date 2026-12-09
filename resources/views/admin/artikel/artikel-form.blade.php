@extends('admin.base')

@php
    $ubah = (bool) $data;
    // Jenis konten: 2 = ketik artikel (default untuk artikel baru), 1 = link ke situs lain
    $tipe = (int) old('type_article', $data->type_article ?? 2);
    $coverUrl = $data && $data->cover ? asset($data->cover) : null;
@endphp

@section('judul', $ubah ? 'Ubah Artikel' : 'Tambah Artikel')

@section('css')
    <link href="{{ asset('js/admin/summernote-bs5.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/admin/summernote-bs5.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .art-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 20px;
            align-items: start;
        }

        .art-samping {
            position: sticky;
            top: 88px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .art-judul-input {
            font-size: 18px !important;
            font-weight: 600;
            padding: 12px 14px !important;
        }

        .art-pilihan-besar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .art-pilihan-besar input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .art-pilihan-besar label {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            margin: 0;
            transition: border-color .15s ease, background .15s ease;
        }

        .art-pilihan-besar label .material-symbols-outlined {
            color: #94a3b8;
            font-size: 22px;
        }

        .art-pilihan-besar label strong {
            display: block;
            font-size: 14px;
            color: #0f172a;
        }

        .art-pilihan-besar label small {
            color: #64748b;
            font-size: 12.5px;
        }

        .art-pilihan-besar input:checked+label {
            border-color: #ff4400;
            background: #fffaf7;
        }

        .art-pilihan-besar input:checked+label .material-symbols-outlined {
            color: #ff4400;
        }

        .art-pilihan-besar input:focus-visible+label {
            outline: 3px solid #ffbf00;
        }

        /* Area cover */
        .art-cover {
            position: relative;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            transition: border-color .15s ease, background .15s ease;
        }

        .art-cover:hover,
        .art-cover.seret {
            border-color: #ff4400;
            background: #fffaf7;
        }

        .art-cover img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .art-cover__kosong {
            text-align: center;
            color: #64748b;
            font-size: 12.5px;
            padding: 12px;
        }

        .art-cover__kosong .material-symbols-outlined {
            font-size: 32px;
            color: #94a3b8;
            display: block;
            margin-bottom: 4px;
        }

        .art-cover-aksi {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .art-cover-aksi .adm-tombol {
            flex: 1;
        }

        /* Editor */
        .note-editor.note-frame {
            border-radius: 12px !important;
            border-color: #d5dbe3 !important;
            overflow: hidden;
        }

        .note-editor .note-toolbar {
            background: #f8fafc !important;
            border-bottom: 1px solid #eef0f3 !important;
        }

        .note-editable {
            background: #fff !important;
            font-size: 15px;
            line-height: 1.7;
        }

        .note-editor.is-invalid {
            border-color: #dc3545 !important;
        }

        .art-galat {
            display: none;
            color: #dc3545;
            font-size: 12.5px;
            margin-top: 6px;
        }

        .art-galat.tampil {
            display: block;
        }

        .art-tombol-simpan {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .art-tombol-simpan .adm-tombol {
            width: 100%;
            justify-content: center;
            padding: 11px 14px;
        }

        @media (max-width: 1100px) {
            .art-form {
                grid-template-columns: 1fr;
            }

            .art-samping {
                position: static;
            }
        }

        @media (max-width: 560px) {
            .art-pilihan-besar {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman">
        <div>
            <x-admin.tombol varian="hantu" ukuran="kecil" ikon="arrow_back" href="{{ route('admin.article') }}">
                Kembali ke Daftar Artikel
            </x-admin.tombol>
        </div>

        <form id="form" method="POST" enctype="multipart/form-data" class="adm-form art-form" novalidate>
            @csrf
            @if ($ubah)
                <input type="hidden" name="q" value="{{ $data->id }}">
            @endif
            <input type="hidden" id="type_article" name="type_article" value="{{ $tipe }}">

            {{-- ===== Kolom utama ===== --}}
            <x-admin.panel :judul="$ubah ? 'Ubah Artikel' : 'Tulis Artikel Baru'" ikon="edit_note">
                <div class="mb-4">
                    <label for="input-title" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" id="input-title" name="title" maxlength="255" required
                        class="form-control art-judul-input @error('title') is-invalid @enderror"
                        value="{{ old('title', $data->title ?? '') }}" placeholder="Tulis judul artikel...">
                    <div class="art-galat @error('title') tampil @enderror" id="err-title">
                        {{ $errors->first('title') ?: 'Judul wajib diisi.' }}</div>
                </div>

                <p class="form-label mb-2">Jenis konten</p>
                <div class="art-pilihan-besar mb-4" role="radiogroup" aria-label="Jenis konten">
                    <input type="radio" name="tr-konten" id="tr-file" value="2" @checked($tipe === 2)>
                    <label for="tr-file">
                        <span class="material-symbols-outlined" aria-hidden="true">edit_document</span>
                        <span><strong>Ketik artikel</strong><small>Tulis isi berita di sini</small></span>
                    </label>
                    <input type="radio" name="tr-konten" id="tr-link" value="1" @checked($tipe === 1)>
                    <label for="tr-link">
                        <span class="material-symbols-outlined" aria-hidden="true">link</span>
                        <span><strong>Link ke situs lain</strong><small>Berita dari sumber luar</small></span>
                    </label>
                </div>

                <div id="div-tambahlink" @class(['d-none' => $tipe !== 1])>
                    <label for="link-info" class="form-label">Alamat link <span class="text-danger">*</span></label>
                    <input type="url" id="link-info" name="link" class="form-control @error('link') is-invalid @enderror"
                        value="{{ old('link', $data && (int) $data->type_article === 1 ? $data->description : '') }}"
                        placeholder="https://contoh.go.id/berita">
                    <div class="art-galat @error('link') tampil @enderror" id="err-link">
                        {{ $errors->first('link') ?: 'Link wajib diisi dan diawali http:// atau https://' }}</div>
                </div>

                <div id="div-tambahfile" @class(['d-none' => $tipe !== 2])>
                    <label for="isiartikel" class="form-label">Isi artikel <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="isiartikel" name="description">{{ old('description', $data && (int) $data->type_article === 2 ? $data->description : '') }}</textarea>
                    <div class="art-galat @error('description') tampil @enderror" id="err-description">
                        {{ $errors->first('description') ?: 'Isi artikel wajib diisi.' }}</div>
                    <div class="form-text">Gambar di dalam artikel: JPG, PNG, WEBP, atau GIF, maksimal 2 MB.</div>
                </div>
            </x-admin.panel>

            {{-- ===== Kolom samping ===== --}}
            <div class="art-samping">
                <x-admin.panel judul="Pengaturan" ikon="tune">
                    <div class="mb-3">
                        <label for="input-date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" id="input-date" name="date" required max="{{ now()->format('Y-m-d') }}"
                            class="form-control @error('date') is-invalid @enderror"
                            value="{{ old('date', $data && $data->date ? \Carbon\Carbon::parse($data->date)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                        <div class="art-galat @error('date') tampil @enderror" id="err-date">
                            {{ $errors->first('date') ?: 'Tanggal wajib diisi.' }}</div>
                    </div>

                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_highline" name="is_highline"
                            value="1" @checked(old('is_highline', $data->is_highline ?? false))>
                        <label class="form-check-label" for="is_highline">Jadikan headline</label>
                    </div>
                    <p class="form-text mb-0">Headline ditampilkan lebih menonjol di halaman berita.</p>
                </x-admin.panel>

                <x-admin.panel judul="Cover" ikon="image">
                    <div class="art-cover" id="cover-area" tabindex="0" role="button"
                        aria-label="Pilih gambar cover">
                        <img id="preview" alt="Pratinjau cover" @if ($coverUrl) src="{{ $coverUrl }}" @else hidden @endif>
                        <div class="art-cover__kosong" id="cover-kosong" @if ($coverUrl) hidden @endif>
                            <span class="material-symbols-outlined" aria-hidden="true">add_photo_alternate</span>
                            Klik atau seret gambar ke sini
                        </div>
                    </div>
                    <input type="file" id="input-cover" name="cover" class="d-none"
                        accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">
                    <div class="art-cover-aksi">
                        <x-admin.tombol varian="garis" ukuran="kecil" ikon="upload" id="btn-pilih-cover">
                            {{ $coverUrl ? 'Ganti cover' : 'Pilih cover' }}</x-admin.tombol>
                        <x-admin.tombol varian="hantu" ukuran="kecil" ikon="undo" id="btn-batal-cover" hidden>
                            Batalkan</x-admin.tombol>
                    </div>
                    <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB. Rasio 16:9 disarankan.</div>
                    <div class="art-galat @error('cover') tampil @enderror" id="err-cover">{{ $errors->first('cover') }}</div>
                </x-admin.panel>

                <div class="art-tombol-simpan">
                    <x-admin.tombol varian="utama" type="submit" id="btn-submit" ikon="{{ $ubah ? 'save' : 'send' }}">
                        {{ $ubah ? 'Simpan Perubahan' : 'Terbitkan Artikel' }}</x-admin.tombol>
                    <x-admin.tombol varian="garis" href="{{ route('admin.article') }}">Batal</x-admin.tombol>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('morejs')
    <script>
        // Dijalankan setelah DOM siap: Bootstrap 5 baru mendaftarkan plugin jQuery (tooltip, dll.)
        // yang dipakai Summernote pada saat DOMContentLoaded.
        $(function() {
            const MAKS = 2 * 1024 * 1024; // 2 MB
            const coverAwal = @json($coverUrl);
            const $form = $('#form');
            const inputCover = document.getElementById('input-cover');
            const preview = document.getElementById('preview');
            const kosong = document.getElementById('cover-kosong');
            const area = document.getElementById('cover-area');
            const btnBatal = document.getElementById('btn-batal-cover');

            function galat(id, tampil, teks) {
                const el = document.getElementById(id);
                if (!el) return;
                if (teks) el.textContent = teks;
                el.classList.toggle('tampil', !!tampil);
            }

            // ---------- Jenis konten ----------
            function aturJenis() {
                const isLink = document.getElementById('tr-link').checked;
                document.getElementById('type_article').value = isLink ? '1' : '2';
                document.getElementById('div-tambahlink').classList.toggle('d-none', !isLink);
                document.getElementById('div-tambahfile').classList.toggle('d-none', isLink);
                galat('err-link', false);
                galat('err-description', false);
            }
            $('input[name="tr-konten"]').on('change', aturJenis);

            // ---------- Editor ----------
            $('#isiartikel').summernote({
                placeholder: 'Tulis isi artikel di sini...',
                tabsize: 2,
                height: 380,
                toolbar: [
                    ['gaya', ['style']],
                    ['huruf', ['bold', 'italic', 'underline', 'clear']],
                    ['paragraf', ['ul', 'ol', 'paragraph']],
                    ['sisip', ['link', 'picture', 'video', 'table']],
                    ['lihat', ['undo', 'redo', 'codeview']]
                ],
                callbacks: {
                    onImageUpload: function(files) {
                        Array.from(files).forEach((f) => unggahGambarEditor(f, this));
                    },
                    onChange: function() {
                        galat('err-description', false);
                        $('.note-editor').removeClass('is-invalid');
                    }
                }
            });

            function unggahGambarEditor(file, editor) {
                if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) {
                    return Swal.fire({
                        icon: 'error',
                        text: 'Gambar harus berformat JPG, PNG, WEBP, atau GIF.'
                    });
                }
                if (file.size > MAKS) {
                    return Swal.fire({
                        icon: 'error',
                        text: 'Ukuran gambar maksimal 2 MB (gambar Anda ' + (file.size / 1048576).toFixed(1) + ' MB).'
                    });
                }
                const fd = new FormData();
                fd.append('file', file);
                fd.append('_token', $('meta[name="csrf-token"]').attr('content'));
                $.ajax({
                    url: @json(route('admin.article.upload.image')),
                    type: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    success: (res) => $(editor).summernote('insertImage', res.url),
                    error: (xhr) => Swal.fire({
                        icon: 'error',
                        title: 'Gagal mengunggah',
                        text: (xhr.responseJSON && xhr.responseJSON.error) || 'Terjadi kesalahan.'
                    })
                });
            }

            // ---------- Cover ----------
            function tampilkanCover(src) {
                preview.hidden = !src;
                kosong.hidden = !!src;
                if (src) preview.src = src;
                else preview.removeAttribute('src');
            }

            // File cover lama hilang/rusak di server -> tampilkan area kosong, bukan ikon gambar rusak
            function coverRusak() {
                preview.hidden = true;
                kosong.hidden = false;
            }
            preview.addEventListener('error', coverRusak);
            if (preview.getAttribute('src') && preview.complete && preview.naturalWidth === 0) coverRusak();

            function pakaiFile(file) {
                galat('err-cover', false);
                if (!file) return;
                if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                    inputCover.value = '';
                    return galat('err-cover', true, 'Cover harus berformat JPG, PNG, atau WEBP.');
                }
                if (file.size > MAKS) {
                    inputCover.value = '';
                    return galat('err-cover', true, 'Ukuran cover maksimal 2 MB (file Anda ' + (file.size / 1048576).toFixed(1) + ' MB).');
                }
                tampilkanCover(URL.createObjectURL(file));
                btnBatal.hidden = false;
            }

            area.addEventListener('click', () => inputCover.click());
            area.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    inputCover.click();
                }
            });
            document.getElementById('btn-pilih-cover').addEventListener('click', () => inputCover.click());
            inputCover.addEventListener('change', () => pakaiFile(inputCover.files[0]));
            btnBatal.addEventListener('click', () => {
                inputCover.value = '';
                tampilkanCover(coverAwal);
                btnBatal.hidden = true;
                galat('err-cover', false);
            });
            ['dragenter', 'dragover'].forEach((ev) => area.addEventListener(ev, (e) => {
                e.preventDefault();
                area.classList.add('seret');
            }));
            ['dragleave', 'drop'].forEach((ev) => area.addEventListener(ev, (e) => {
                e.preventDefault();
                area.classList.remove('seret');
            }));
            area.addEventListener('drop', (e) => {
                const f = e.dataTransfer.files[0];
                if (!f) return;
                const dt = new DataTransfer();
                dt.items.add(f);
                inputCover.files = dt.files;
                pakaiFile(f);
            });

            // ---------- Validasi sebelum kirim ----------
            $('#input-title').on('input', () => galat('err-title', false));
            $('#input-date').on('change', () => galat('err-date', false));
            $('#link-info').on('input', () => galat('err-link', false));

            $form.on('submit', function(e) {
                let pertama = null;
                const tandai = (id, el, teks) => {
                    galat(id, true, teks);
                    pertama = pertama || el;
                };
                if (!$('#input-title').val().trim()) tandai('err-title', document.getElementById('input-title'));
                if (!$('#input-date').val()) tandai('err-date', document.getElementById('input-date'));
                if (document.getElementById('tr-link').checked) {
                    const link = $('#link-info').val().trim();
                    if (!/^https?:\/\/\S+/i.test(link)) tandai('err-link', document.getElementById('link-info'),
                        'Link wajib diisi dan diawali http:// atau https://');
                } else {
                    const isi = $('#isiartikel').summernote('code');
                    const adaTeks = $('<div>').html(isi).text().trim() !== '' || /<(img|iframe)\b/i.test(isi);
                    if (!adaTeks) {
                        $('.note-editor').addClass('is-invalid');
                        tandai('err-description', document.querySelector('.note-editor'));
                    }
                }
                if (pertama) {
                    e.preventDefault();
                    pertama.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return;
                }
                $('#btn-submit').prop('disabled', true).find('span:last').text('Menyimpan...');
            });

            aturJenis();
        });
    </script>
@endsection
