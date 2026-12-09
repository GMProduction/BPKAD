@extends('admin.base')

@section('title', 'Kustomisasi Produk Hukum')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .prh-nav-tabs {
            display: flex;
            gap: 8px;
            padding: 12px 20px;
            border-bottom: 1px solid var(--adm-garis);
            background: #fafafa;
            overflow-x: auto;
        }

        .prh-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--adm-teks-2);
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .prh-tab-btn:hover {
            color: var(--adm-teks);
            background: rgba(0, 0, 0, 0.03);
        }

        .prh-tab-btn.aktif {
            color: var(--adm-aksen);
            background: var(--adm-aksen-lembut);
            border-color: rgba(255, 68, 0, 0.2);
            font-weight: 600;
        }

        .prh-tab-btn .badge-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 10px;
            background: #e2e8f0;
            color: #475569;
        }

        .prh-tab-btn.aktif .badge-count {
            background: var(--adm-aksen);
            color: #fff;
        }

        .prh-pane {
            display: none;
            padding: 20px;
        }

        .prh-pane.aktif {
            display: block;
        }

        .prh-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .prh-section-info h4 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 4px 0;
            color: var(--adm-teks);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .prh-section-info p {
            font-size: 13px;
            color: var(--adm-teks-2);
            margin: 0;
        }

        .prh-nama-dokumen {
            font-weight: 600;
            color: var(--adm-teks);
            font-size: 14px;
            line-height: 1.4;
        }

        .prh-meta {
            font-size: 12px;
            color: var(--adm-teks-2);
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 768px) {
            .prh-nav-tabs {
                padding: 10px 12px;
            }

            .prh-pane {
                padding: 15px 12px;
            }

            .prh-section-header {
                flex-direction: column;
                align-items: stretch;
            }

            .prh-section-header .d-flex {
                flex-direction: column;
            }

            .prh-section-header .d-flex .adm-tombol {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Produk Hukum BPKAD" ikon="gavel"
            deskripsi="Kelola peraturan daerah (PERDA) dan peraturan walikota (PERWALI) yang dipublikasikan di website BPKAD Kota Surakarta."
            tanpa-jarak>

            {{-- Tab Navigasi --}}
            <div class="prh-nav-tabs" role="tablist">
                <button type="button" class="prh-tab-btn aktif" id="tab-btn-perda" data-tab="perda" role="tab"
                    aria-selected="true" aria-controls="panel-perda">
                    <span class="material-symbols-outlined" style="font-size:18px;">account_balance</span>
                    <span>Peraturan Daerah (PERDA)</span>
                    <span class="badge-count" id="count-perda">{{ count($regions) }}</span>
                </button>
                <button type="button" class="prh-tab-btn" id="tab-btn-perwali" data-tab="perwali" role="tab"
                    aria-selected="false" aria-controls="panel-perwali">
                    <span class="material-symbols-outlined" style="font-size:18px;">policy</span>
                    <span>Peraturan Walikota (PERWALI)</span>
                    <span class="badge-count" id="count-perwali">{{ count($mayors) }}</span>
                </button>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 1: PERATURAN DAERAH (PERDA)                          --}}
            {{-- ======================================================== --}}
            <div class="prh-pane aktif" id="panel-perda" role="tabpanel" aria-labelledby="tab-btn-perda">
                <div class="prh-section-header">
                    <div class="prh-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">account_balance</span>
                            Daftar Peraturan Daerah (PERDA)
                        </h4>
                        <p>Dokumen PERDA yang dapat diakses publik pada menu Produk Hukum > Perda.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('produkhukumperda') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="add" type="button" class="btn-tambah-hukum" data-category="region">
                            Tambah PERDA
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-perda">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Nama Peraturan Daerah</th>
                                <th style="width: 200px;">Jenis & Tautan Dokumen</th>
                                <th style="width: 110px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($regions as $index => $item)
                                <tr>
                                    <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="prh-nama-dokumen">{{ $item->name }}</div>
                                        <div class="prh-meta">
                                            <span>
                                                <span class="material-symbols-outlined" style="font-size:14px;vertical-align:middle;">calendar_today</span>
                                                {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ((int) $item->type === 1)
                                            @if (!empty($item->link))
                                                <a href="{{ $item->link }}" target="_blank" rel="noopener"
                                                    class="adm-lencana adm-lencana--biru text-decoration-none" title="Buka tautan di tab baru">
                                                    <span class="material-symbols-outlined" style="font-size:15px;margin-right:3px;">link</span>
                                                    Tautan URL
                                                    <span class="material-symbols-outlined" style="font-size:13px;margin-left:2px;">open_in_new</span>
                                                </a>
                                            @else
                                                <span class="adm-lencana adm-lencana--abu">Tautan Kosong</span>
                                            @endif
                                        @else
                                            @if (!empty($item->link))
                                                <a href="{{ asset($item->link) }}" target="_blank" rel="noopener"
                                                    class="adm-lencana adm-lencana--hijau text-decoration-none" title="Unduh/Lihat berkas">
                                                    <span class="material-symbols-outlined" style="font-size:15px;margin-right:3px;">description</span>
                                                    Berkas Dokumen
                                                    <span class="material-symbols-outlined" style="font-size:13px;margin-left:2px;">download</span>
                                                </a>
                                            @else
                                                <span class="adm-lencana adm-lencana--abu">Berkas Kosong</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-edit-hukum"
                                                data-id="{{ $item->id }}" data-category="region" data-name="{{ $item->name }}"
                                                data-content-type="{{ (int) $item->type === 2 ? 'file' : 'link' }}"
                                                data-url="{{ (int) $item->type === 1 ? $item->link : '' }}"
                                                data-file="{{ (int) $item->type === 2 ? $item->link : '' }}"
                                                title="Ubah data PERDA">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-perda"
                                                data-id="{{ $item->id }}" data-name="{{ $item->name }}" title="Hapus PERDA">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="adm-kosong my-2">
                                            <span class="material-symbols-outlined text-muted" style="font-size:36px;">gavel</span>
                                            <p class="text-muted fw-semibold mt-1 mb-0">Belum ada data Peraturan Daerah (PERDA).</p>
                                            <small class="text-muted">Klik tombol "Tambah PERDA" di atas untuk menambahkan peraturan daerah.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ======================================================== --}}
            {{-- TAB 2: PERATURAN WALIKOTA (PERWALI)                      --}}
            {{-- ======================================================== --}}
            <div class="prh-pane" id="panel-perwali" role="tabpanel" aria-labelledby="tab-btn-perwali">
                <div class="prh-section-header">
                    <div class="prh-section-info">
                        <h4>
                            <span class="material-symbols-outlined text-primary">policy</span>
                            Daftar Peraturan Walikota (PERWALI)
                        </h4>
                        <p>Dokumen PERWALI yang dapat diakses publik pada menu Produk Hukum > Perwali.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('produkhukumperwali') }}" target="_blank"
                            rel="noopener">
                            Lihat di Website
                        </x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="add" type="button" class="btn-tambah-hukum" data-category="mayor">
                            Tambah PERWALI
                        </x-admin.tombol>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-perwali">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th>Nama Peraturan Walikota</th>
                                <th style="width: 200px;">Jenis & Tautan Dokumen</th>
                                <th style="width: 110px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mayors as $index => $item)
                                <tr>
                                    <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="prh-nama-dokumen">{{ $item->name }}</div>
                                        <div class="prh-meta">
                                            <span>
                                                <span class="material-symbols-outlined" style="font-size:14px;vertical-align:middle;">calendar_today</span>
                                                {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ((int) $item->type === 1)
                                            @if (!empty($item->link))
                                                <a href="{{ $item->link }}" target="_blank" rel="noopener"
                                                    class="adm-lencana adm-lencana--biru text-decoration-none" title="Buka tautan di tab baru">
                                                    <span class="material-symbols-outlined" style="font-size:15px;margin-right:3px;">link</span>
                                                    Tautan URL
                                                    <span class="material-symbols-outlined" style="font-size:13px;margin-left:2px;">open_in_new</span>
                                                </a>
                                            @else
                                                <span class="adm-lencana adm-lencana--abu">Tautan Kosong</span>
                                            @endif
                                        @else
                                            @if (!empty($item->link))
                                                <a href="{{ asset($item->link) }}" target="_blank" rel="noopener"
                                                    class="adm-lencana adm-lencana--hijau text-decoration-none" title="Unduh/Lihat berkas">
                                                    <span class="material-symbols-outlined" style="font-size:15px;margin-right:3px;">description</span>
                                                    Berkas Dokumen
                                                    <span class="material-symbols-outlined" style="font-size:13px;margin-left:2px;">download</span>
                                                </a>
                                            @else
                                                <span class="adm-lencana adm-lencana--abu">Berkas Kosong</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil adm-tombol--ikon btn-edit-hukum"
                                                data-id="{{ $item->id }}" data-category="mayor" data-name="{{ $item->name }}"
                                                data-content-type="{{ (int) $item->type === 2 ? 'file' : 'link' }}"
                                                data-url="{{ (int) $item->type === 1 ? $item->link : '' }}"
                                                data-file="{{ (int) $item->type === 2 ? $item->link : '' }}"
                                                title="Ubah data PERWALI">
                                                <span class="material-symbols-outlined">edit</span>
                                            </button>
                                            <button type="button" class="adm-tombol adm-tombol--hantu-bahaya adm-tombol--kecil adm-tombol--ikon btn-drop-perwali"
                                                data-id="{{ $item->id }}" data-name="{{ $item->name }}" title="Hapus PERWALI">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="adm-kosong my-2">
                                            <span class="material-symbols-outlined text-muted" style="font-size:36px;">policy</span>
                                            <p class="text-muted fw-semibold mt-1 mb-0">Belum ada data Peraturan Walikota (PERWALI).</p>
                                            <small class="text-muted">Klik tombol "Tambah PERWALI" di atas untuk menambahkan peraturan walikota.</small>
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
    {{-- MODAL FORM TAMBAH / UBAH PRODUK HUKUM                    --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalFormHukum" tabindex="-1" aria-labelledby="modalFormHukumJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFormHukumJudul">Tambah Data Produk Hukum</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formHukum" method="POST" action="{{ route('customize.produkhukum.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="hukum-category" name="category" value="region">
                    <input type="hidden" id="hukum-id" name="id" value="">

                    <div class="modal-body">
                        {{-- Kategori Badge --}}
                        <div class="mb-3 d-flex align-items-center gap-2">
                            <span class="text-muted small fw-semibold">Kategori:</span>
                            <span class="adm-lencana adm-lencana--oranye" id="hukum-category-badge">PERDA</span>
                        </div>

                        {{-- Nama Peraturan --}}
                        <div class="mb-3">
                            <label for="hukum-name" class="form-label fw-semibold">Nama / Judul Peraturan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="hukum-name" name="name" rows="2"
                                placeholder="Contoh: Peraturan Daerah Kota Surakarta Nomor 5 Tahun 2023 tentang..." required></textarea>
                            <div class="form-text">Tuliskan nama lengkap peraturan hukum sesuai dokumen resmi.</div>
                        </div>

                        {{-- Pilihan Konten: Link atau File --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">Jenis Konten Dokumen <span class="text-danger">*</span></label>
                            <div class="adm-pilihan">
                                <input type="radio" name="content_type" id="content-type-link" value="link" checked>
                                <label for="content-type-link">
                                    <span class="material-symbols-outlined">link</span>
                                    Tautan URL
                                </label>

                                <input type="radio" name="content_type" id="content-type-file" value="file">
                                <label for="content-type-file">
                                    <span class="material-symbols-outlined">upload_file</span>
                                    Unggah Berkas
                                </label>
                            </div>
                        </div>

                        {{-- Form Input Link --}}
                        <div class="mb-3" id="group-content-link">
                            <label for="hukum-url" class="form-label fw-semibold">Tautan URL Dokumen <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <span class="material-symbols-outlined text-muted" style="font-size:18px;">link</span>
                                </span>
                                <input type="url" class="form-control" id="hukum-url" name="url"
                                    placeholder="https://jdih.surakarta.go.id/dokumen/..." value="https://">
                                <button class="btn btn-outline-secondary" type="button" id="btn-test-url" title="Uji buka link di tab baru">
                                    <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;">open_in_new</span> Uji
                                </button>
                            </div>
                            <div class="form-text">Masukkan tautan resmi (misalnya tautan JDIH Kota Surakarta). Wajib diawali http:// atau https://.</div>
                        </div>

                        {{-- Form Input File --}}
                        <div class="mb-3" id="group-content-file" hidden>
                            <label for="hukum-file" class="form-label fw-semibold">Pilih Berkas Dokumen <span class="text-danger" id="file-required-mark">*</span></label>
                            <input type="file" class="form-control" id="hukum-file" name="file"
                                accept="application/pdf,image/jpeg,image/png,image/webp">
                            <div class="form-text">Format didukung: PDF, JPG, PNG, atau WEBP. Maksimal 2 MB.</div>

                            {{-- Info Berkas Saat Edit --}}
                            <div class="mt-2 p-2 px-3 bg-light rounded border d-none small align-items-center justify-content-between" id="edit-file-info">
                                <div>
                                    <span class="material-symbols-outlined text-success" style="font-size:16px;vertical-align:middle;margin-right:4px;">task_alt</span>
                                    Berkas saat ini: <a href="#" target="_blank" rel="noopener" id="edit-file-link" class="fw-semibold text-primary">Lihat Dokumen</a>
                                </div>
                                <span class="text-muted small">Kosongkan jika tidak mengganti berkas.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-submit-hukum">Simpan</x-admin.tombol>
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
            const modalFormHukum = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalFormHukum'));

            // ========================================================
            // 1. TAB MANAGEMENT
            // ========================================================
            function aktifkanTab(tabId, updateUrl = true) {
                if (tabId !== 'perwali') {
                    tabId = 'perda';
                }

                $('.prh-tab-btn').removeClass('aktif').attr('aria-selected', 'false');
                $(`.prh-tab-btn[data-tab="${tabId}"]`).addClass('aktif').attr('aria-selected', 'true');

                $('.prh-pane').removeClass('aktif');
                $(`#panel-${tabId}`).addClass('aktif');

                if (updateUrl && history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.set('tab', tabId);
                    url.hash = '#' + tabId;
                    history.replaceState(null, '', url.toString());
                }

                if (tabId === 'perwali' && $.fn.DataTable.isDataTable('#table-perwali')) {
                    $('#table-perwali').DataTable().columns.adjust().responsive?.recalc();
                } else if (tabId === 'perda' && $.fn.DataTable.isDataTable('#table-perda')) {
                    $('#table-perda').DataTable().columns.adjust().responsive?.recalc();
                }
            }

            $('.prh-tab-btn').on('click', function () {
                const tab = $(this).data('tab');
                aktifkanTab(tab, true);
            });

            // Baca tab awal
            const flashTab = @json(session('tab', ''));
            const urlParams = new URLSearchParams(window.location.search);
            const queryTab = urlParams.get('tab');
            const hashTab = window.location.hash.replace('#', '');
            const initialTab = flashTab || queryTab || hashTab || 'perda';
            aktifkanTab(initialTab, false);

            // ========================================================
            // 2. DATATABLES INITIALIZATION
            // ========================================================
            $('#table-perda').DataTable({
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari data PERDA...',
                    emptyTable: 'Belum ada data Peraturan Daerah (PERDA).'
                }),
                layout: window.ADM_DT_TATA,
                order: [[0, 'asc']]
            });

            $('#table-perwali').DataTable({
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari data PERWALI...',
                    emptyTable: 'Belum ada data Peraturan Walikota (PERWALI).'
                }),
                layout: window.ADM_DT_TATA,
                order: [[0, 'asc']]
            });

            // ========================================================
            // 3. SWITCH JENIS KONTEN (LINK / FILE)
            // ========================================================
            function toggleContentType(type) {
                if (type === 'file') {
                    $('#group-content-link').prop('hidden', true);
                    $('#hukum-url').prop('required', false);

                    $('#group-content-file').prop('hidden', false);
                    const isEdit = $('#hukum-id').val() !== '';
                    const hasFile = $('#edit-file-info').hasClass('d-flex');
                    if (isEdit && hasFile) {
                        $('#hukum-file').prop('required', false);
                        $('#file-required-mark').hide();
                    } else {
                        $('#hukum-file').prop('required', true);
                        $('#file-required-mark').show();
                    }
                } else {
                    $('#group-content-file').prop('hidden', true);
                    $('#hukum-file').prop('required', false);

                    $('#group-content-link').prop('hidden', false);
                    $('#hukum-url').prop('required', true);
                }
            }

            $('input[name="content_type"]').on('change', function () {
                toggleContentType(this.value);
            });

            // Tombol uji URL
            $('#btn-test-url').on('click', function () {
                const u = $('#hukum-url').val().trim();
                if (u && (u.startsWith('http://') || u.startsWith('https://'))) {
                    window.open(u, '_blank', 'noopener,noreferrer');
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tautan Belum Valid',
                        text: 'Tautan harus diawali dengan http:// atau https://.'
                    });
                }
            });

            // Validasi ukuran berkas di browser
            $('#hukum-file').on('change', function () {
                const file = this.files?.[0];
                if (file && file.size > MAKS_FILE_BYTES) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran Berkas Terlalu Besar',
                        text: 'Ukuran berkas maksimal 2 MB. Berkas yang Anda pilih berukuran ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.'
                    });
                    this.value = '';
                }
            });

            // ========================================================
            // 4. MODAL TAMBAH & UBAH
            // ========================================================
            // Tambah Baru
            $(document).on('click', '.btn-tambah-hukum', function () {
                const category = $(this).data('category') || 'region';
                const label = category === 'mayor' ? 'PERWALI' : 'PERDA';

                $('#formHukum')[0].reset();
                $('#hukum-id').val('');
                $('#hukum-category').val(category);
                $('#hukum-category-badge').text(label);
                $('#modalFormHukumJudul').text('Tambah Data Produk Hukum ' + label);

                $('#content-type-link').prop('checked', true);
                $('#hukum-url').val('https://');
                $('#edit-file-info').addClass('d-none').removeClass('d-flex');

                toggleContentType('link');
                modalFormHukum.show();
            });

            // Ubah Data
            $(document).on('click', '.btn-edit-hukum', function () {
                const id = $(this).data('id');
                const category = $(this).data('category') || 'region';
                const name = $(this).data('name') || '';
                const contentType = $(this).data('content-type') || 'link';
                const url = $(this).data('url') || '';
                const file = $(this).data('file') || '';

                const label = category === 'mayor' ? 'PERWALI' : 'PERDA';

                $('#formHukum')[0].reset();
                $('#hukum-id').val(id);
                $('#hukum-category').val(category);
                $('#hukum-category-badge').text(label);
                $('#modalFormHukumJudul').text('Ubah Data Produk Hukum ' + label);
                $('#hukum-name').val(name);

                if (contentType === 'file') {
                    $('#content-type-file').prop('checked', true);
                    if (file) {
                        $('#edit-file-link').attr('href', file.startsWith('http') ? file : '{{ url('/') }}' + file);
                        $('#edit-file-info').removeClass('d-none').addClass('d-flex');
                    } else {
                        $('#edit-file-info').addClass('d-none').removeClass('d-flex');
                    }
                    toggleContentType('file');
                } else {
                    $('#content-type-link').prop('checked', true);
                    $('#hukum-url').val(url || 'https://');
                    $('#edit-file-info').addClass('d-none').removeClass('d-flex');
                    toggleContentType('link');
                }

                modalFormHukum.show();
            });

            // Submit Form via AJAX
            $('#formHukum').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-hukum');
                btn.prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalFormHukum.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Data berhasil disimpan.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            const cat = $('#hukum-category').val();
                            window.location.search = '?tab=' + (cat === 'mayor' ? 'perwali' : 'perda');
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menyimpan data.';
                        if (xhr.responseJSON?.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON?.errors) {
                            const errs = Object.values(xhr.responseJSON.errors).flat();
                            msg = errs.join('<br>');
                        }
                        Swal.fire({ icon: 'error', title: 'Gagal', html: msg });
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            // ========================================================
            // 5. HAPUS DATA (PERDA & PERWALI)
            // ========================================================
            // Hapus PERDA
            $(document).on('click', '.btn-drop-perda', function () {
                const id = $(this).data('id');
                const name = $(this).data('name');

                Swal.fire({
                    title: 'Hapus Data PERDA?',
                    html: `Dokumen PERDA <strong>"${name}"</strong> beserta berkas terkait akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-produkhukum/perda/destroy/${id}`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data PERDA berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.search = '?tab=perda';
                                });
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus data PERDA.';
                                if (xhr.responseJSON?.message) {
                                    msg = xhr.responseJSON.message;
                                }
                                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                            }
                        });
                    }
                });
            });

            // Hapus PERWALI
            $(document).on('click', '.btn-drop-perwali', function () {
                const id = $(this).data('id');
                const name = $(this).data('name');

                Swal.fire({
                    title: 'Hapus Data PERWALI?',
                    html: `Dokumen PERWALI <strong>"${name}"</strong> beserta berkas terkait akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-produkhukum/perwali/destroy/${id}`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data PERWALI berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.search = '?tab=perwali';
                                });
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus data PERWALI.';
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
