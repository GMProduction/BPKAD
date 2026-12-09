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

        <x-admin.panel judul="Informasi tentang Profil Badan Publik" ikon="account_balance" tanpa-jarak
            deskripsi="{{ $data->count() }} dokumen — mis. daftar informasi publik, SK pejabat PPID, struktur organisasi.">
            <x-slot:aksi>
                <x-admin.tombol varian="utama" ikon="add" onclick="bukaTambah()">Tambah Dokumen</x-admin.tombol>
            </x-slot:aksi>

            <table class="adm-tabel" id="table-data">
                <thead>
                    <tr>
                        <th class="adm-kol-no">#</th>
                        <th>Nama Informasi</th>
                        <th>Lampiran</th>
                        <th class="adm-kol-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $v)
                        <tr>
                            <td class="adm-kol-no">{{ $loop->iteration }}</td>
                            <td class="adm-tabel__nama">{{ $v->information }}</td>
                            <td>
                                <a href="{{ $v->target }}" target="_blank" rel="noopener" class="text-decoration-none">
                                    @if ((int) $v->type === 1)
                                        <x-admin.lencana warna="merah" ikon="picture_as_pdf">PDF</x-admin.lencana>
                                    @else
                                        <x-admin.lencana warna="biru" ikon="link">Link</x-admin.lencana>
                                    @endif
                                    <span class="visually-hidden">(membuka tab baru)</span>
                                </a>
                            </td>
                            <td class="adm-kol-aksi">
                                <x-admin.tombol varian="hantu" ukuran="kecil" ikon="edit" hanya-ikon
                                    label="Ubah {{ $v->information }}" class="btn-edit" data-id="{{ $v->id }}"
                                    data-type="{{ $v->type }}" data-link="{{ $v->target }}"
                                    data-information="{{ $v->information }}" />
                                <x-admin.tombol varian="hantu-bahaya" ukuran="kecil" ikon="delete" hanya-ikon
                                    label="Hapus {{ $v->information }}" class="btn-delete" data-id="{{ $v->id }}" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-admin.panel>
    </div>

    {{-- ===== Modal Tambah ===== --}}
    <div class="modal fade adm-modal" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="form-save" method="POST" enctype="multipart/form-data" class="adm-form">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTambahLabel">Tambah Dokumen Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama-info" class="form-label">Nama informasi</label>
                            <input type="text" id="nama-info" name="information" class="form-control" maxlength="255"
                                placeholder="mis. SK Pejabat PPID 2026" value="{{ old('information') }}" required>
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
                            <input class="form-control" type="file" id="upload-file" name="file"
                                accept="application/pdf,.pdf" onchange="cekUkuranFile(this)" required>
                            <div class="form-text">Format PDF, maksimal 2 MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" type="submit" id="btn-submit" ikon="save">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== Modal Ubah ===== --}}
    <div class="modal fade adm-modal" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="form-patch" method="POST" enctype="multipart/form-data" class="adm-form"
                    action="{{ route('admin.information.public.patch') }}">
                    @csrf
                    <input type="hidden" name="id" id="id-edit">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditLabel">Ubah Dokumen Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="e-nama-info" class="form-label">Nama informasi</label>
                            <input type="text" id="e-nama-info" name="information-edit" class="form-control"
                                maxlength="255" required>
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
                            <input type="url" id="e-link-info" name="e-link-edit" class="form-control"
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
@endsection

@section('morejs')
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
        integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous">
    </script>
    <script>
        const MAKS_FILE = 2 * 1024 * 1024; // 2 MB
        let modalTambah, modalEdit, tabel;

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

        // Tampilkan input link ATAU file; yang tersembunyi dinonaktifkan agar tidak ikut divalidasi
        function aturKonten(radioLink, divLink, inputLink, divFile, inputFile) {
            const isLink = document.getElementById(radioLink).checked;
            document.getElementById(divLink).classList.toggle('d-none', !isLink);
            document.getElementById(divFile).classList.toggle('d-none', isLink);
            document.getElementById(inputLink).disabled = !isLink;
            document.getElementById(inputFile).disabled = isLink;
        }
        const switchtambahKonten = () => aturKonten('tr-link', 'div-tambahlink', 'link-info', 'div-tambahfile', 'upload-file');
        const switcheditKonten = () => aturKonten('er-link', 'div-editlink', 'e-link-info', 'div-editfile', 'upload-file-edit');

        function bukaTambah() {
            switchtambahKonten();
            modalTambah.show();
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
            modalTambah = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambah'));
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

            $('#form-save').on('submit', function(e) {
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
                const isLink = String(d.type) !== '1';
                document.getElementById('id-edit').value = d.id;
                document.getElementById('e-nama-info').value = d.information || '';
                document.getElementById('er-link').checked = isLink;
                document.getElementById('er-file').checked = !isLink;
                document.getElementById('e-link-info').value = isLink ? (d.link || '') : '';
                const file = document.getElementById('upload-file-edit');
                file.value = '';
                file.required = isLink;
                document.getElementById('info-file-edit').textContent = isLink ?
                    'Format PDF, maksimal 2 MB. Wajib dipilih karena dokumen sebelumnya berupa link.' :
                    'Format PDF, maksimal 2 MB. Kosongkan bila tidak ingin mengganti file.';
                switcheditKonten();
                modalEdit.show();
            });

            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();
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
                    $.post(@json(route('admin.information.delete')), {
                            id: tombol.dataset.id,
                            _token: $('meta[name="csrf-token"]').attr('content')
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

            @if ($errors->any() && old('information') !== null)
                bukaTambah();
            @endif
        });
    </script>
@endsection
