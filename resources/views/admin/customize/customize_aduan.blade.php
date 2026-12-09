@extends('admin.base')

@section('judul', 'Kustomisasi Aduan')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Navigasi Tab Aduan */
        .adu-nav-tabs {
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

        .adu-tab-btn {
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

        .adu-tab-btn .material-symbols-outlined {
            font-size: 19px;
            color: #64748b;
            transition: color .2s ease;
        }

        .adu-tab-btn:hover {
            color: var(--adm-teks);
            background: #ffffff;
            border-color: var(--adm-garis-2);
        }

        .adu-tab-btn.aktif {
            color: var(--adm-aksen);
            background: #ffffff;
            border-color: #fed7aa;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .adu-tab-btn.aktif .material-symbols-outlined {
            color: var(--adm-aksen);
        }

        /* Pane Tab */
        .adu-pane {
            display: none;
        }

        .adu-pane.aktif {
            display: block;
            animation: aduFade .2s ease;
        }

        @keyframes aduFade {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Section Header */
        .adu-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 16px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--adm-garis);
            flex-wrap: wrap;
        }

        .adu-section-info h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--adm-teks);
            margin: 0 0 4px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .adu-section-info p {
            font-size: 13px;
            color: var(--adm-teks-2);
            margin: 0;
        }

        /* Stat Badge */
        .adu-stat-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .adu-stat-badge--total { background: #f1f5f9; color: #334155; }
        .adu-stat-badge--proses { background: #fef3c7; color: #b45309; }
        .adu-stat-badge--selesai { background: #dcfce7; color: #15803d; }
        .adu-stat-badge--sisa { background: #e0f2fe; color: #0369a1; }
    </style>
@endsection

@section('content')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Kustomisasi Aduan" ikon="campaign"
            deskripsi="Kelola berkas SK pengelola aduan dan data statistik penanganan aduan masyarakat BPKAD Kota Surakarta.">

            {{-- Navigasi 2 Tab --}}
            <nav class="adu-nav-tabs" role="tablist" aria-label="Navigasi Menu Aduan">
                <button type="button" role="tab" class="adu-tab-btn aktif" id="tab-btn-pengelola-aduan"
                    data-tab="pengelola-aduan" aria-controls="panel-pengelola-aduan" aria-selected="true">
                    <span class="material-symbols-outlined">description</span>
                    <span>SK Pengelola Aduan</span>
                </button>
                <button type="button" role="tab" class="adu-tab-btn" id="tab-btn-grafik" data-tab="grafik"
                    aria-controls="panel-grafik" aria-selected="false">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <span>Grafik & Rekap Aduan</span>
                </button>
            </nav>

            {{-- ======================================================== --}}
            {{-- TAB 1: SK PENGELOLA ADUAN                                --}}
            {{-- ======================================================== --}}
            <div class="adu-pane aktif" id="panel-pengelola-aduan" role="tabpanel" aria-labelledby="tab-btn-pengelola-aduan">
                <div class="adu-section-header">
                    <div class="adu-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">description</span>
                            SK Pengelola Aduan BPKAD
                        </h4>
                        <p>Dokumen SK Pengelola Aduan per tahun yang ditampilkan pada halaman publik SK Aduan.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('skaduan') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="calendar_add_on" type="button" id="btn-tambah-tahun-sk">
                            Tambah Tahun
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-sk-aduan">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="width: 120px;" class="text-center">Tahun</th>
                                <th>Berkas Dokumen SK</th>
                                <th style="width: 120px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $item)
                                <tr>
                                    <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                    <td class="text-center fw-bold fs-6 text-dark">{{ $item->year }}</td>
                                    <td>
                                        @if (!empty($item->quarter_1))
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <a href="{{ asset($item->quarter_1) }}" target="_blank" rel="noopener"
                                                    class="adm-lencana adm-lencana--biru text-decoration-none" title="Buka berkas di tab baru">
                                                    <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;margin-right:4px;">open_in_new</span>
                                                    Lihat Dokumen SK
                                                </a>
                                                <button type="button" class="adm-tombol adm-tombol--garis adm-tombol--kecil btn-upload-sk-modal"
                                                    data-id="{{ $item->id }}" data-year="{{ $item->year }}" title="Ganti berkas SK">
                                                    <span class="material-symbols-outlined" style="font-size:15px;">edit</span> Ganti
                                                </button>
                                                <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-sk-file"
                                                    data-id="{{ $item->id }}" data-year="{{ $item->year }}" data-quarter="1" title="Hapus berkas SK">
                                                    <span class="material-symbols-outlined">delete</span>
                                                </button>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="adm-lencana adm-lencana--abu">
                                                    <span class="material-symbols-outlined" style="font-size:14px;vertical-align:middle;margin-right:2px;">attach_file_off</span>
                                                    Belum Ada Berkas
                                                </span>
                                                <button type="button" class="adm-tombol adm-tombol--garis adm-tombol--kecil btn-upload-sk-modal"
                                                    data-id="{{ $item->id }}" data-year="{{ $item->year }}">
                                                    <span class="material-symbols-outlined" style="font-size:15px;">upload</span> Unggah Berkas
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-sk-year"
                                            data-id="{{ $item->id }}" data-year="{{ $item->year }}" title="Hapus Tahun {{ $item->year }}">
                                            <span class="material-symbols-outlined">delete_sweep</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="adm-kosong my-2">
                                            <span class="material-symbols-outlined text-muted" style="font-size:36px;">folder_off</span>
                                            <p class="text-muted fw-semibold mt-1 mb-0">Belum ada data SK Pengelola Aduan.</p>
                                            <small class="text-muted">Klik tombol "Tambah Tahun" di atas untuk menambahkan tahun dokumen.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 2: GRAFIK & REKAP ADUAN                              --}}
            {{-- ======================================================== --}}
            <div class="adu-pane" id="panel-grafik" role="tabpanel" aria-labelledby="tab-btn-grafik">
                <div class="adu-section-header">
                    <div class="adu-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">bar_chart</span>
                            Grafik & Rekap Aduan Masyarakat
                        </h4>
                        <p>Data rekapitulasi status aduan yang ditampilkan pada grafik interaktif di /aduan/grafikaduan.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('grafikaduan') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="calendar_add_on" type="button" id="btn-tambah-tahun-grafik">
                            Tambah Tahun
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-data-grafik">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="width: 110px;" class="text-center">Tahun</th>
                                <th class="text-center">Total Aduan</th>
                                <th class="text-center">Sedang Diproses</th>
                                <th class="text-center">Selesai Ditangani</th>
                                <th class="text-center">Belum Diproses</th>
                                <th style="width: 100px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataCharts as $index => $item)
                                @php
                                    $sisa = max(0, (int)$item->total - ((int)$item->process + (int)$item->finish));
                                @endphp
                                <tr>
                                    <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                    <td class="text-center fw-bold fs-6 text-dark">{{ $item->year }}</td>
                                    <td class="text-center">
                                        <span class="adu-stat-badge adu-stat-badge--total">{{ $item->total }} aduan</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="adu-stat-badge adu-stat-badge--proses">{{ $item->process }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="adu-stat-badge adu-stat-badge--selesai">{{ $item->finish }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="adu-stat-badge adu-stat-badge--sisa">{{ $sisa }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-edit-grafik-modal"
                                                data-id="{{ $item->id }}" data-year="{{ $item->year }}"
                                                data-total="{{ $item->total }}" data-process="{{ $item->process }}" data-finish="{{ $item->finish }}"
                                                title="Ubah Angka Statistik">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-chart"
                                                data-id="{{ $item->id }}" data-year="{{ $item->year }}" title="Hapus Tahun {{ $item->year }}">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="adm-kosong my-2">
                                            <span class="material-symbols-outlined text-muted" style="font-size:36px;">bar_chart</span>
                                            <p class="text-muted fw-semibold mt-1 mb-0">Belum ada data rekapitulasi grafik aduan.</p>
                                            <small class="text-muted">Klik tombol "Tambah Tahun" di atas untuk menambahkan data tahunan.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </x-admin.panel>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL TAMBAH TAHUN SK ADUAN                              --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalTambahTahunSK" tabindex="-1" aria-labelledby="modalTambahTahunSKJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahTahunSKJudul">Tambah Tahun SK Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formTambahTahunSK" method="POST" action="{{ route('customize.aduan') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="sk-year-select" class="form-label fw-semibold">Pilih Tahun <span class="text-danger">*</span></label>
                            <select class="form-select" id="sk-year-select" name="year" required>
                                <option value="">-- Pilih Tahun --</option>
                                @php $thn = (int) date('Y'); @endphp
                                @for ($y = $thn + 1; $y >= $thn - 6; $y--)
                                    <option value="{{ $y }}" {{ $y === $thn ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-submit-tahun-sk">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL UNGGAH BERKAS SK ADUAN                             --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalUploadSK" tabindex="-1" aria-labelledby="modalUploadSKJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUploadSKJudul">Unggah Dokumen SK Pengelola Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formUploadSK" method="POST" action="{{ route('customize.aduan.change.attachment') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="upload-sk-id" name="id" value="">
                    <input type="hidden" name="name" value="1">

                    <div class="modal-body">
                        <div class="p-2 px-3 bg-light rounded border mb-3 small">
                            <div><strong>Dokumen:</strong> SK Pengelola Aduan</div>
                            <div><strong>Tahun:</strong> <span id="upload-sk-year">-</span></div>
                        </div>

                        <div class="mb-3">
                            <label for="upload-sk-file" class="form-label fw-semibold">Pilih Berkas Lampiran <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="upload-sk-file" name="file"
                                accept="application/pdf,image/jpeg,image/png,image/webp" required>
                            <div class="form-text">Format: PDF, JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="upload" type="submit" id="btn-submit-upload-sk">Unggah</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL TAMBAH TAHUN REKAP / GRAFIK                        --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalTambahTahunGrafik" tabindex="-1" aria-labelledby="modalTambahTahunGrafikJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahTahunGrafikJudul">Tambah Data Grafik Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formTambahTahunGrafik" method="POST" action="{{ route('customize.aduan.chart') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="grafik-year-select" class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                            <select class="form-select" id="grafik-year-select" name="year" required>
                                <option value="">-- Pilih Tahun --</option>
                                @php $thn = (int) date('Y'); @endphp
                                @for ($y = $thn + 1; $y >= $thn - 6; $y--)
                                    <option value="{{ $y }}" {{ $y === $thn ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="grafik-total" class="form-label fw-semibold small">Total Aduan</label>
                                <input type="number" class="form-control" id="grafik-total" name="total" min="0" value="0" required>
                            </div>
                            <div class="col-md-4">
                                <label for="grafik-process" class="form-label fw-semibold small">Sedang Diproses</label>
                                <input type="number" class="form-control" id="grafik-process" name="process" min="0" value="0" required>
                            </div>
                            <div class="col-md-4">
                                <label for="grafik-finish" class="form-label fw-semibold small">Selesai</label>
                                <input type="number" class="form-control" id="grafik-finish" name="finish" min="0" value="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-submit-tahun-grafik">Simpan</x-admin.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL UBAH DATA STATISTIK REKAP ADUAN                    --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalEditGrafik" tabindex="-1" aria-labelledby="modalEditGrafikJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditGrafikJudul">Ubah Data Statistik Aduan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formEditGrafik">
                    @csrf
                    <input type="hidden" id="edit-grafik-id" value="">

                    <div class="modal-body">
                        <div class="p-2 px-3 bg-light rounded border mb-3 small">
                            <strong>Tahun Rekap:</strong> <span id="edit-grafik-year">-</span>
                        </div>

                        <div class="mb-3">
                            <label for="edit-grafik-total" class="form-label fw-semibold">Jumlah Total Aduan Masuk <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit-grafik-total" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-grafik-process" class="form-label fw-semibold">Jumlah Sedang Dalam Proses <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit-grafik-process" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-grafik-finish" class="form-label fw-semibold">Jumlah Selesai Ditangani <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit-grafik-finish" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-submit-edit-grafik">Simpan Perubahan</x-admin.tombol>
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

            const modalTahunSK = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahTahunSK'));
            const modalUploadSK = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUploadSK'));
            const modalTahunGrafik = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahTahunGrafik'));
            const modalEditGrafik = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditGrafik'));

            // ========================================================
            // 1. TAB MANAGEMENT
            // ========================================================
            function aktifkanTab(tabId, updateUrl = true) {
                if (tabId !== 'grafik') {
                    tabId = 'pengelola-aduan';
                }

                $('.adu-tab-btn').removeClass('aktif').attr('aria-selected', 'false');
                $(`.adu-tab-btn[data-tab="${tabId}"]`).addClass('aktif').attr('aria-selected', 'true');

                $('.adu-pane').removeClass('aktif');
                $(`#panel-${tabId}`).addClass('aktif');

                if (updateUrl && history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabId);
                    url.hash = '#' + tabId;
                    history.replaceState(null, '', url.toString());
                }

                if (tabId === 'grafik' && $.fn.DataTable.isDataTable('#table-data-grafik')) {
                    $('#table-data-grafik').DataTable().columns.adjust().responsive?.recalc();
                } else if (tabId === 'pengelola-aduan' && $.fn.DataTable.isDataTable('#table-sk-aduan')) {
                    $('#table-sk-aduan').DataTable().columns.adjust().responsive?.recalc();
                }
            }

            $('.adu-tab-btn').on('click', function () {
                const tab = $(this).data('tab');
                aktifkanTab(tab, true);
            });

            // Baca tab awal dari session flash, hash, atau query params
            const flashTab = @json(session('tab', session('type', '')));
            const urlParams = new URLSearchParams(window.location.search);
            const queryTab = urlParams.get('tab');
            const hashTab = window.location.hash.replace('#', '');
            const initialTab = flashTab || queryTab || hashTab || 'pengelola-aduan';
            aktifkanTab(initialTab, false);

            // ========================================================
            // 2. DATATABLES INITIALIZATION
            // ========================================================
            const dtSK = $('#table-sk-aduan').DataTable({
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari SK aduan...',
                    emptyTable: 'Belum ada data SK Pengelola Aduan.'
                }),
                layout: window.ADM_DT_TATA,
                order: [[1, 'desc']]
            });

            const dtGrafik = $('#table-data-grafik').DataTable({
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari data grafik...',
                    emptyTable: 'Belum ada data grafik aduan.'
                }),
                layout: window.ADM_DT_TATA,
                order: [[1, 'desc']]
            });

            // ========================================================
            // 3. SK PENGELOLA ADUAN CRUD
            // ========================================================
            // Buka Modal Tambah Tahun SK
            $('#btn-tambah-tahun-sk').on('click', function () {
                $('#formTambahTahunSK')[0].reset();
                modalTahunSK.show();
            });

            // Submit Tambah Tahun SK via AJAX
            $('#formTambahTahunSK').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-tahun-sk');
                btn.prop('disabled', true);

                $.ajax({
                    url: '{{ route('customize.aduan') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalTahunSK.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Tahun SK berhasil ditambahkan.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menambahkan tahun SK.';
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

            // Buka Modal Unggah Berkas SK
            $(document).on('click', '.btn-upload-sk-modal', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');

                $('#upload-sk-id').val(id);
                $('#upload-sk-year').text(year);
                $('#upload-sk-file').val('');
                modalUploadSK.show();
            });

            // Validasi berkas SK di browser
            $('#upload-sk-file').on('change', function () {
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

            // Submit Unggah Berkas SK via AJAX
            $('#formUploadSK').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-upload-sk');
                btn.prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: '{{ route('customize.aduan.change.attachment') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalUploadSK.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Berkas SK berhasil disimpan.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menyimpan berkas.';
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

            // Hapus Berkas Lampiran SK
            $(document).on('click', '.btn-drop-sk-file', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');
                const quarter = $(this).data('quarter') || 1;

                Swal.fire({
                    title: 'Hapus Berkas SK?',
                    html: `Berkas lampiran SK Pengelola Aduan tahun <strong>${year}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-aduan/${id}/drop-attachment/${quarter}`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Berkas berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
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

            // Hapus Seluruh Baris Tahun SK
            $(document).on('click', '.btn-drop-sk-year', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');

                Swal.fire({
                    title: `Hapus Tahun ${year}?`,
                    html: `Seluruh data SK dan berkas lampiran tahun <strong>${year}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus Seluruh Tahun',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-aduan/${id}/drop-year`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data tahun berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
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

            // ========================================================
            // 4. GRAFIK & REKAP ADUAN CRUD
            // ========================================================
            // Buka Modal Tambah Tahun Grafik
            $('#btn-tambah-tahun-grafik').on('click', function () {
                $('#formTambahTahunGrafik')[0].reset();
                modalTahunGrafik.show();
            });

            // Submit Tambah Tahun Grafik via AJAX
            $('#formTambahTahunGrafik').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-tahun-grafik');
                btn.prop('disabled', true);

                $.ajax({
                    url: '{{ route('customize.aduan.chart') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalTahunGrafik.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Tahun grafik berhasil ditambahkan.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.search = '?tab=grafik';
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menambahkan tahun grafik.';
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

            // Buka Modal Ubah Data Statistik Grafik
            $(document).on('click', '.btn-edit-grafik-modal', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');
                const total = $(this).data('total');
                const process = $(this).data('process');
                const finish = $(this).data('finish');

                $('#edit-grafik-id').val(id);
                $('#edit-grafik-year').text(year);
                $('#edit-grafik-total').val(total);
                $('#edit-grafik-process').val(process);
                $('#edit-grafik-finish').val(finish);

                modalEditGrafik.show();
            });

            // Submit Ubah Data Statistik Grafik
            $('#formEditGrafik').on('submit', async function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-edit-grafik');
                btn.prop('disabled', true);

                const id = $('#edit-grafik-id').val();
                const total = $('#edit-grafik-total').val();
                const process = $('#edit-grafik-process').val();
                const finish = $('#edit-grafik-finish').val();

                try {
                    // Update 3 fields sequentially via changeChart endpoint
                    await $.post(`/admin/kustomisasi-aduan/chart/${id}/change/total`, { _token: '{{ csrf_token() }}', value: total });
                    await $.post(`/admin/kustomisasi-aduan/chart/${id}/change/process`, { _token: '{{ csrf_token() }}', value: process });
                    await $.post(`/admin/kustomisasi-aduan/chart/${id}/change/finish`, { _token: '{{ csrf_token() }}', value: finish });

                    modalEditGrafik.hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data statistik aduan berhasil diperbarui.',
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.search = '?tab=grafik';
                    });
                } catch (xhr) {
                    let msg = 'Gagal menyimpan perubahan.';
                    if (xhr.responseJSON?.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                } finally {
                    btn.prop('disabled', false);
                }
            });

            // Hapus Baris Rekap / Grafik
            $(document).on('click', '.btn-drop-chart', function () {
                const id = $(this).data('id');
                const year = $(this).data('year');

                Swal.fire({
                    title: `Hapus Grafik Tahun ${year}?`,
                    html: `Seluruh data statistik aduan tahun <strong>${year}</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus Data',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-aduan/chart/${id}/drop-chart`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data grafik berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.search = '?tab=grafik';
                                });
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus data grafik.';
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
