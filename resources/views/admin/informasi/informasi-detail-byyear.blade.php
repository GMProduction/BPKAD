@extends('admin.base')
@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman">
        <div>
            <x-admin.tombol varian="hantu" ukuran="kecil" ikon="arrow_back" href="{{ route('admin.information.index') }}">
                Kembali ke Informasi Publik
            </x-admin.tombol>
        </div>

        <x-admin.panel :judul="$category->name" ikon="event_repeat" tanpa-jarak
            deskripsi="{{ $data->count() }} dokumen · {{ $information_categories->count() }} nama informasi">
            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="tune" onclick="kelolaKategori()">Kelola Nama Informasi</x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="add" onclick="bukaTambah()">Tambah Dokumen</x-admin.tombol>
            </x-slot:aksi>

            @include('admin.informasi.partials.tabel-dokumen', ['idTabel' => 'table-data', 'data' => $data])
        </x-admin.panel>
    </div>

    {{-- ===== Modal Tambah ===== --}}
    <div class="modal fade adm-modal" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data" id="form-submit-information" class="adm-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahLabel">Tambah Dokumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="information_categories" class="form-label">Nama informasi</label>
                            <div class="input-group">
                                <select id="information_categories" name="category" class="form-select" required>
                                    <option value="">Pilih Nama Informasi</option>
                                    @foreach ($information_categories as $k)
                                        <option value="{{ $k->id }}" @selected(old('category') == $k->id)>{{ $k->name }}</option>
                                    @endforeach
                                </select>
                                <x-admin.tombol varian="garis" ikon="add" onclick="bukaTambahKategori()">Baru</x-admin.tombol>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="year" class="form-label">Tahun</label>
                            <select id="year" name="year" class="form-select" required>
                                <option value="">Pilih Tahun</option>
                                @foreach ($tahun_pilihan as $th)
                                    <option value="{{ $th }}" @selected(old('year') == $th)>{{ $th }}</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="form-label mb-2">Lampiran</p>
                        <div class="adm-pilihan mb-3" role="radiogroup" aria-label="Jenis lampiran">
                            <input type="radio" name="tr-konten" id="tr-link" value="link" checked>
                            <label for="tr-link"><span class="material-symbols-outlined" aria-hidden="true">link</span>Link</label>
                            <input type="radio" name="tr-konten" id="tr-file" value="file">
                            <label for="tr-file"><span class="material-symbols-outlined" aria-hidden="true">upload_file</span>File PDF</label>
                        </div>
                        <div id="div-tambahlink">
                            <label for="link-info" class="form-label">Alamat link</label>
                            <input type="url" id="link-info" name="link" class="form-control" placeholder="https://..."
                                value="{{ old('link') }}" required>
                        </div>
                        <div class="d-none" id="div-tambahfile">
                            <label for="upload-file" class="form-label">File</label>
                            <input type="file" class="form-control" id="upload-file" name="file"
                                accept="application/pdf,.pdf" onchange="cekUkuranFile(this)" required>
                            <div class="form-text">Format PDF, maksimal 2 MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" type="submit" ikon="save">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== Modal Tambah Nama Informasi ===== --}}
    <div class="modal fade adm-modal" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content adm-form">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKategoriLabel">Tambah Nama Informasi</h5>
                    <button type="button" class="btn-close" aria-label="Tutup" onclick="tutupTambahKategori()"></button>
                </div>
                <div class="modal-body">
                    <label for="information_category_name" class="form-label">Nama informasi</label>
                    <input type="text" class="form-control" id="information_category_name" maxlength="255"
                        name="information_category_name" placeholder="mis. Laporan Realisasi Anggaran" required>
                </div>
                <div class="modal-footer">
                    <x-admin.tombol varian="garis" onclick="tutupTambahKategori()">Batal</x-admin.tombol>
                    <x-admin.tombol varian="utama" id="btn-add-category" ikon="save">Simpan</x-admin.tombol>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Modal Ubah ===== --}}
    <div class="modal fade adm-modal" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.information.patch') }}"
                    id="form-patch" class="adm-form">
                    @csrf
                    <input type="hidden" name="id" id="id-edit">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel">Ubah Dokumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="information_categories_edit" class="form-label">Nama informasi</label>
                            <select id="information_categories_edit" name="category_edit" class="form-select" required>
                                <option value="">Pilih Nama Informasi</option>
                                @foreach ($information_categories as $k)
                                    <option value="{{ $k->id }}">{{ $k->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="year_edit" class="form-label">Tahun</label>
                            <select id="year_edit" name="year_edit" class="form-select" required>
                                <option value="">Pilih Tahun</option>
                                @foreach ($tahun_pilihan as $th)
                                    <option value="{{ $th }}">{{ $th }}</option>
                                @endforeach
                            </select>
                        </div>
                        <p class="form-label mb-2">Lampiran</p>
                        <div class="adm-pilihan mb-3" role="radiogroup" aria-label="Jenis lampiran">
                            <input type="radio" name="er-konten" id="er-link" value="er-link" checked>
                            <label for="er-link"><span class="material-symbols-outlined" aria-hidden="true">link</span>Link</label>
                            <input type="radio" name="er-konten" id="er-file" value="er-file">
                            <label for="er-file"><span class="material-symbols-outlined" aria-hidden="true">upload_file</span>File PDF</label>
                        </div>
                        <div id="div-editlink">
                            <label for="e-link-info" class="form-label">Alamat link</label>
                            <input type="url" class="form-control" id="e-link-info" name="e-link-edit"
                                placeholder="https://..." required>
                        </div>
                        <div class="d-none" id="div-editfile">
                            <label for="upload-file-edit" class="form-label">Ganti file</label>
                            <input class="form-control" type="file" id="upload-file-edit" name="file-edit"
                                accept="application/pdf,.pdf" onchange="cekUkuranFile(this)">
                            <div class="form-text" id="info-file-edit">Format PDF, maksimal 2 MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" type="submit" id="btn-patch" ikon="save">Simpan Perubahan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('admin.informasi.partials.kelola-kategori')
@endsection

@section('morejs')
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
        integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous">
    </script>
    <script>
        const MAKS_FILE = 2 * 1024 * 1024; // 2 MB
        const URL_TAMBAH_KATEGORI = @json(route('admin.information.category.add', ['id' => $category->id]));
        let daftarKategori = @json($information_categories);
        let modalTambah, modalKategori, modalEdit, tabel;

        function cekUkuranFile(input) {
            const f = input.files && input.files[0];
            if (!f) return;
            const pdf = /[.]pdf$/i.test(f.name) && (!f.type || f.type === 'application/pdf');
            if (!pdf || f.size > MAKS_FILE) {
                Swal.fire({
                    icon: 'error',
                    text: !pdf ? 'File harus berformat PDF.' : 'Ukuran file maksimal 2 MB (file Anda ' + (f.size / 1048576).toFixed(1) + ' MB).'
                });
                input.value = '';
            }
        }

        // Tampilkan input link ATAU file; yang tersembunyi dinonaktifkan agar tidak ikut terkirim/divalidasi
        function aturKonten(radioLink, divLink, inputLink, divFile, inputFile) {
            const isLink = document.getElementById(radioLink).checked;
            document.getElementById(divLink).classList.toggle('d-none', !isLink);
            document.getElementById(divFile).classList.toggle('d-none', isLink);
            document.getElementById(inputLink).disabled = !isLink;
            document.getElementById(inputFile).disabled = isLink;
        }
        const switchtambahKonten = () => aturKonten('tr-link', 'div-tambahlink', 'link-info', 'div-tambahfile', 'upload-file');
        const switcheditKonten = () => aturKonten('er-link', 'div-editlink', 'e-link-info', 'div-editfile', 'upload-file-edit');

        // Pilihan nama informasi (tambah & ubah) diisi ulang dengan aman
        function generateCategoryOption(data) {
            daftarKategori = data;
            const tambah = document.getElementById('information_categories');
            const edit = document.getElementById('information_categories_edit');
            isiPilihanKategori(tambah, data, tambah.value);
            isiPilihanKategori(edit, data, edit.value);
            tambah.options[0].textContent = 'Pilih Nama Informasi';
            edit.options[0].textContent = 'Pilih Nama Informasi';
        }

        function bukaTambah() {
            switchtambahKonten();
            modalTambah.show();
        }

        function bukaTambahKategori() {
            modalTambah.hide();
            modalKategori.show();
            setTimeout(() => document.getElementById('information_category_name').focus(), 300);
        }

        function tutupTambahKategori() {
            modalKategori.hide();
            modalTambah.show();
        }

        function kelolaKategori() {
            bukaKelolaKategori(daftarKategori, generateCategoryOption);
        }

        async function addInformationCategory() {
            const input = document.getElementById('information_category_name');
            const nama = input.value.trim();
            try {
                const res = await $.post(URL_TAMBAH_KATEGORI, {
                    information_category_name: nama
                });
                generateCategoryOption(res.payload);
                const baru = res.payload.find((k) => k.name === nama);
                if (baru) document.getElementById('information_categories').value = baru.id;
                input.value = '';
                tutupTambahKategori();
            } catch (e) {
                Swal.fire({
                    icon: 'error',
                    text: (e.responseJSON && e.responseJSON.message) || 'Terjadi kesalahan.'
                });
            }
        }

        function konfirmasiKirim(form, teks) {
            if (!form.reportValidity()) return;
            Swal.fire({
                title: 'Konfirmasi',
                icon: 'question',
                text: teks,
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Batal'
            }).then((r) => {
                if (r.isConfirmed) form.submit();
            });
        }

        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                }
            });
            modalTambah = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambah'));
            modalKategori = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahKategori'));
            modalEdit = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEdit'));

            tabel = $('#table-data').DataTable({
                language: window.ADM_DT_BAHASA,
                    layout: window.ADM_DT_TATA,
                order: [],
                columnDefs: [{
                    orderable: false,
                    targets: [0, -1]
                }]
            });

            $(document).on('change', 'input[name="tr-konten"]', switchtambahKonten);
            $(document).on('change', 'input[name="er-konten"]', switcheditKonten);
            switchtambahKonten();
            switcheditKonten();

            $('#btn-add-category').on('click', function(e) {
                e.preventDefault();
                addInformationCategory();
            });
            $('#information_category_name').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addInformationCategory();
                }
            });

            $('#form-submit-information').on('submit', function(e) {
                e.preventDefault();
                konfirmasiKirim(this, 'Yakin ingin menambah dokumen ini?');
            });
            $('#form-patch').on('submit', function(e) {
                e.preventDefault();
                konfirmasiKirim(this, 'Yakin ingin menyimpan perubahan?');
            });

            $(document).on('click', '.btn-edit', function(e) {
                e.preventDefault();
                const d = this.dataset;
                const isLink = String(d.type) === '0';
                document.getElementById('id-edit').value = d.id;
                document.getElementById('information_categories_edit').value = d.category;
                document.getElementById('year_edit').value = d.year;
                document.getElementById('er-link').checked = isLink;
                document.getElementById('er-file').checked = !isLink;
                document.getElementById('e-link-info').value = isLink ? (d.link || '') : '';
                const file = document.getElementById('upload-file-edit');
                file.value = '';
                file.required = isLink; // dulu link -> wajib unggah PDF bila pindah ke file
                document.getElementById('info-file-edit').textContent = isLink ?
                    'Format PDF, maksimal 2 MB. Wajib dipilih karena dokumen sebelumnya berupa link.' :
                    'Format PDF, maksimal 2 MB. Kosongkan bila tidak ingin mengganti file.';
                switcheditKonten();
                modalEdit.show();
            });

            $(document).on('click', '.btn-hapus-detail', function() {
                const tombol = this;
                Swal.fire({
                    title: 'Hapus dokumen?',
                    text: 'Dokumen dan file PDF-nya akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    $.post(@json(route('admin.information-detail.delete')), {
                            id: tombol.dataset.id
                        })
                        .done(function() {
                            tabel.row($(tombol).closest('tr')).remove().draw(false);
                            Swal.fire({
                                icon: 'success',
                                text: 'Dokumen dihapus.',
                                timer: 1400,
                                showConfirmButton: false
                            });
                        })
                        .fail(function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                text: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus data.'
                            });
                        });
                });
            });

            // Bila ada error validasi saat menambah, buka kembali form tambah agar isian tidak hilang
            @if ($errors->any() && old('year') !== null && old('id') === null)
                bukaTambah();
            @endif
        });
    </script>
@endsection
