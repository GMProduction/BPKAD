@extends('admin.base')
@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@php
    $tabNonBerkala = [
        [
            'id' => 'sertamerta',
            'jenis' => 'informasi-serta-merta',
            'judul' => 'Serta Merta',
            'ikon' => 'campaign',
            'tabel' => 'table-data-serta-merta',
            'data' => $data_serta_merta,
            'catatan' => 'Informasi yang berkaitan dengan hajat hidup orang banyak dan ketertiban umum serta wajib diumumkan secara serta merta tanpa penundaan.',
        ],
        [
            'id' => 'setiapsaat',
            'jenis' => 'informasi-setiap-saat',
            'judul' => 'Setiap Saat',
            'ikon' => 'schedule',
            'tabel' => 'table-data-setiap-saat',
            'data' => $data_setiap_saat,
            'catatan' => 'Informasi yang harus disediakan Badan Publik dan siap diberikan kepada Pemohon Informasi Publik ketika ada permohonan.',
        ],
        [
            'id' => 'dikecualikan',
            'jenis' => 'informasi-di-kecualikan',
            'judul' => 'Dikecualikan',
            'ikon' => 'lock',
            'tabel' => 'table-data-di-kecualikan',
            'data' => $data_dikecualikan,
            'catatan' => 'Informasi yang tidak dapat diakses Pemohon Informasi Publik sesuai Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.',
        ],
    ];
@endphp

@section('content')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman">
        <x-admin.pengingat-halaman />

        <ul class="nav adm-tab" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="berkala-tab" data-bs-toggle="tab" data-bs-target="#berkala"
                    type="button" role="tab" aria-controls="berkala" aria-selected="true">
                    Berkala <x-admin.lencana warna="abu">{{ $data_berkala->count() }}</x-admin.lencana>
                </button>
            </li>
            @foreach ($tabNonBerkala as $t)
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="{{ $t['id'] }}-tab" data-bs-toggle="tab"
                        data-bs-target="#{{ $t['id'] }}" type="button" role="tab" aria-controls="{{ $t['id'] }}"
                        aria-selected="false">
                        {{ $t['judul'] }} <x-admin.lencana warna="abu">{{ $t['data']->count() }}</x-admin.lencana>
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="myTabContent">

            {{-- ===== Berkala ===== --}}
            <div class="tab-pane fade show active" id="berkala" role="tabpanel" aria-labelledby="berkala-tab">
                <x-admin.panel judul="Informasi Berkala" ikon="event_repeat" tanpa-jarak
                    deskripsi="Wajib diperbarui dan diumumkan kepada publik secara berkala, sekurang-kurangnya setiap 6 bulan sekali.">
                    <table class="adm-tabel">
                        <thead>
                            <tr>
                                <th class="adm-kol-no">#</th>
                                <th>Kategori</th>
                                <th>Dokumen</th>
                                <th>Tahun terbaru</th>
                                <th class="adm-kol-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data_berkala as $v)
                                <tr>
                                    <td class="adm-kol-no">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="adm-tabel__nama">{{ $v->name }}</span>
                                        @if (!is_null($v->jumlah_sub))
                                            <span class="adm-tabel__sub">{{ $v->jumlah_sub }} sub-kategori</span>
                                        @endif
                                    </td>
                                    <td>
                                        <x-admin.lencana :warna="$v->jumlah_dokumen ? 'abu' : 'merah'">
                                            {{ $v->jumlah_dokumen }} dokumen
                                        </x-admin.lencana>
                                    </td>
                                    <td>{{ $v->tahun_terbaru ?? '—' }}</td>
                                    <td class="adm-kol-aksi">
                                        <x-admin.tombol varian="garis" ukuran="kecil" ikon="folder_open"
                                            href="{{ route('admin.information.periodic', ['slug' => $v->slug]) }}">
                                            Kelola
                                        </x-admin.tombol>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"><x-admin.kosong ikon="folder_off" judul="Belum ada kategori berkala" /></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </x-admin.panel>
            </div>

            {{-- ===== Serta Merta / Setiap Saat / Dikecualikan ===== --}}
            @foreach ($tabNonBerkala as $t)
                <div class="tab-pane fade" id="{{ $t['id'] }}" role="tabpanel" aria-labelledby="{{ $t['id'] }}-tab">
                    <x-admin.panel judul="Informasi {{ $t['judul'] }}" :ikon="$t['ikon']" :deskripsi="$t['catatan']"
                        tanpa-jarak>
                        <x-slot:aksi>
                            <x-admin.tombol varian="utama" ikon="add" onclick="openModalTambah('{{ $t['jenis'] }}')">
                                Tambah Informasi
                            </x-admin.tombol>
                        </x-slot:aksi>
                        @include('admin.informasi.partials.tabel-dokumen', [
                            'idTabel' => $t['tabel'],
                            'data' => $t['data'],
                            'jenis' => $t['jenis'],
                        ])
                    </x-admin.panel>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Modal Tambah ===== --}}
    <div class="modal fade adm-modal" id="modalTambah" tabindex="-1" aria-labelledby="judul-modal-tambah" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data" id="form-submit-information" class="adm-form"
                    action="{{ route('admin.information.non-periodic.add') }}">
                    @csrf
                    <input type="hidden" name="tab" id="tab-tambah" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="judul-modal-tambah">Tambah Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="information_categories" class="form-label">Nama informasi</label>
                            <div class="input-group">
                                <select id="information_categories" name="category" class="form-select" required></select>
                                <x-admin.tombol varian="garis" ikon="add" onclick="openModalKategori()">Baru</x-admin.tombol>
                                <x-admin.tombol varian="garis" ikon="tune" onclick="kelolaKategoriAktif()">Kelola</x-admin.tombol>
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
                            <input type="file" id="upload-file" name="file" class="form-control"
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

    {{-- ===== Modal Tambah Kategori ===== --}}
    <div class="modal fade adm-modal" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content adm-form">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahKategoriLabel">Tambah Nama Informasi</h5>
                    <button type="button" class="btn-close" aria-label="Tutup" onclick="tutupModalKategori()"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="slug-information-name" name="slug">
                    <label for="information_category_name" class="form-label">Nama informasi</label>
                    <input type="text" class="form-control" id="information_category_name" maxlength="255"
                        name="information_category_name" placeholder="mis. Laporan Realisasi Anggaran" required>
                </div>
                <div class="modal-footer">
                    <x-admin.tombol varian="garis" onclick="tutupModalKategori()">Batal</x-admin.tombol>
                    <x-admin.tombol varian="utama" id="btn-add-category" ikon="save">Simpan</x-admin.tombol>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Modal Ubah ===== --}}
    <div class="modal fade adm-modal" id="modalEdit" tabindex="-1" aria-labelledby="title-modal-edit" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data" id="form-patch" class="adm-form"
                    action="{{ route('admin.information.patch') }}">
                    @csrf
                    <input type="hidden" name="id" id="id-edit">
                    <input type="hidden" name="tab" id="tab-edit" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title-modal-edit">Ubah Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="information_categories_edit" class="form-label">Nama informasi</label>
                            <select id="information_categories_edit" name="category_edit" class="form-select" required></select>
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
                            <input type="url" id="e-link-info" name="e-link-edit" class="form-control"
                                placeholder="https://..." required>
                        </div>
                        <div class="d-none" id="div-editfile">
                            <label for="upload-file-edit" class="form-label">Ganti file</label>
                            <input type="file" id="upload-file-edit" name="file-edit" class="form-control"
                                accept="application/pdf,.pdf" onchange="cekUkuranFile(this)">
                            <div class="form-text" id="info-file-edit">Format PDF, maksimal 2 MB. Kosongkan bila tidak
                                ingin mengganti file.</div>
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
            const TAB_JENIS = {
                'informasi-serta-merta': 'sertamerta',
                'informasi-setiap-saat': 'setiapsaat',
                'informasi-di-kecualikan': 'dikecualikan'
            };
            const JUDUL_JENIS = {
                'informasi-serta-merta': 'Serta Merta',
                'informasi-setiap-saat': 'Setiap Saat',
                'informasi-di-kecualikan': 'Dikecualikan'
            };
            const kategori = {
                'informasi-serta-merta': @json($categories_serta_merta),
                'informasi-setiap-saat': @json($categories_setiap_saat),
                'informasi-di-kecualikan': @json($categories_dikecualikan)
            };
            let jenisAktif = '';
            let modalTambahInst, modalKategoriInst, modalEditInst;

            function cekUkuranFile(input) {
                const f = input.files && input.files[0];
                if (!f) return;
                const pdf = /\.pdf$/i.test(f.name) && (!f.type || f.type === 'application/pdf');
                if (!pdf || f.size > MAKS_FILE) {
                    Swal.fire({
                        icon: 'error',
                        text: !pdf ? 'File harus berformat PDF.' : 'Ukuran file maksimal 2 MB (file Anda ' + (f.size / 1048576).toFixed(1) + ' MB).'
                    });
                    input.value = '';
                }
            }

            // Tampilkan input link ATAU file; input yang tersembunyi dinonaktifkan agar tidak ikut terkirim/divalidasi
            function aturKonten(radioLinkId, divLink, inputLink, divFile, inputFile) {
                const isLink = document.getElementById(radioLinkId).checked;
                document.getElementById(divLink).classList.toggle('d-none', !isLink);
                document.getElementById(divFile).classList.toggle('d-none', isLink);
                document.getElementById(inputLink).disabled = !isLink;
                document.getElementById(inputFile).disabled = isLink;
            }

            function switchtambahKonten() {
                aturKonten('tr-link', 'div-tambahlink', 'link-info', 'div-tambahfile', 'upload-file');
            }

            function switchEditKonten() {
                aturKonten('er-link', 'div-editlink', 'e-link-info', 'div-editfile', 'upload-file-edit');
            }

            function openModalTambah(jenis) {
                jenisAktif = jenis;
                document.querySelector('#modalTambah .modal-title').textContent = 'Tambah Informasi ' + JUDUL_JENIS[jenis];
                document.getElementById('modalTambahKategoriLabel').textContent = 'Tambah Nama Informasi ' + JUDUL_JENIS[jenis];
                document.getElementById('tab-tambah').value = TAB_JENIS[jenis] || '';
                isiPilihanKategori(document.getElementById('information_categories'), kategori[jenis]);
                switchtambahKonten();
                modalTambahInst.show();
            }

            function tutupModalKategori() {
                modalKategoriInst.hide();
                modalTambahInst.show();
            }

            function openModalKategori() {
                document.getElementById('slug-information-name').value = jenisAktif;
                modalTambahInst.hide();
                modalKategoriInst.show();
            }

            function perbaruiKategori(jenis, daftar) {
                kategori[jenis] = daftar;
                const pilihTambah = document.getElementById('information_categories');
                isiPilihanKategori(pilihTambah, daftar, pilihTambah.value);
            }

            function kelolaKategoriAktif() {
                modalTambahInst.hide();
                const jenis = jenisAktif;
                bukaKelolaKategori(kategori[jenis], function(daftar) {
                    perbaruiKategori(jenis, daftar);
                });
                document.getElementById('modalKelolaKategori').addEventListener('hidden.bs.modal', function() {
                    modalTambahInst.show();
                }, {
                    once: true
                });
            }

            async function addCategoryNonPeriodic() {
                const nama = document.getElementById('information_category_name').value.trim();
                try {
                    const res = await $.post(@json(route('admin.information.non-periodic.category')), {
                        information_category_name: nama,
                        slug: jenisAktif
                    });
                    perbaruiKategori(jenisAktif, res.payload);
                    // pilih kategori yang baru dibuat
                    const baru = res.payload.find((k) => k.name === nama);
                    if (baru) document.getElementById('information_categories').value = baru.id;
                    document.getElementById('information_category_name').value = '';
                    modalKategoriInst.hide();
                    modalTambahInst.show();
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        text: (e.responseJSON && e.responseJSON.message) || 'Terjadi kesalahan.'
                    });
                }
            }

            function openModalEdit(btn) {
                const d = btn.dataset;
                const jenis = d.jenis;
                document.getElementById('title-modal-edit').textContent = 'Ubah Informasi ' + (JUDUL_JENIS[jenis] || '');
                document.getElementById('id-edit').value = d.id;
                document.getElementById('tab-edit').value = TAB_JENIS[jenis] || '';
                isiPilihanKategori(document.getElementById('information_categories_edit'), kategori[jenis], d.category);
                document.getElementById('year_edit').value = d.year;
                const isLink = String(d.type) === '0';
                document.getElementById('er-link').checked = isLink;
                document.getElementById('er-file').checked = !isLink;
                document.getElementById('e-link-info').value = isLink ? (d.link || '') : '';
                document.getElementById('upload-file-edit').value = '';
                document.getElementById('upload-file-edit').required = isLink; // dulu link -> wajib unggah PDF bila pindah ke file
                document.getElementById('info-file-edit').textContent = isLink ?
                    'Format PDF, maksimal 2 MB. Wajib dipilih karena dokumen sebelumnya berupa link.' :
                    'Format PDF, maksimal 2 MB. Kosongkan bila tidak ingin mengganti file.';
                switchEditKonten();
                modalEditInst.show();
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
                }).then(function(r) {
                    if (r.isConfirmed) form.submit();
                });
            }

            $(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                modalTambahInst = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambah'));
                modalKategoriInst = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahKategori'));
                modalEditInst = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEdit'));

                $('#table-data-serta-merta, #table-data-setiap-saat, #table-data-di-kecualikan').DataTable({
                    language: window.ADM_DT_BAHASA,
                    layout: window.ADM_DT_TATA,
                    order: [],
                    columnDefs: [{
                        orderable: false,
                        targets: [0, -1]
                    }]
                });

                $(document).on('change', 'input[name="tr-konten"]', switchtambahKonten);
                $(document).on('change', 'input[name="er-konten"]', switchEditKonten);
                switchtambahKonten();
                switchEditKonten();

                $('#btn-add-category').on('click', function(e) {
                    e.preventDefault();
                    addCategoryNonPeriodic();
                });

                $('#form-submit-information').on('submit', function(e) {
                    e.preventDefault();
                    konfirmasiKirim(this, 'Yakin ingin menambah data informasi?');
                });
                $('#form-patch').on('submit', function(e) {
                    e.preventDefault();
                    konfirmasiKirim(this, 'Yakin ingin mengubah data informasi?');
                });

                $(document).on('click', '.btn-edit', function(e) {
                    e.preventDefault();
                    openModalEdit(this);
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
                    }).then(function(r) {
                        if (!r.isConfirmed) return;
                        $.post(@json(route('admin.information-detail.delete')), {
                                id: tombol.dataset.id
                            })
                            .done(function() {
                                const tabel = $(tombol).closest('table').DataTable();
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
            });
        </script>
    @endsection
