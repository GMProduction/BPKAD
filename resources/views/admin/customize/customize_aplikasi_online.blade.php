@extends('admin.customize.base')

@section('judul', 'Aplikasi Online')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
          integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .adm-tabel-ikon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--adm-garis-2);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .adm-tabel-ikon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
        }

        .adm-tabel-ikon .material-symbols-outlined {
            font-size: 24px;
            color: #94a3b8;
        }

        .adm-desk-pendek {
            font-size: 13px;
            color: var(--adm-teks);
            font-weight: 500;
            max-width: 220px;
        }

        .adm-desk-panjang {
            font-size: 12.5px;
            color: var(--adm-teks-2);
            line-height: 1.4;
            max-width: 320px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Aplikasi Online" ikon="apps"
            deskripsi="Kelola daftar aplikasi daring dan layanan digital BPKAD yang ditampilkan pada bagian 'Aplikasi Online' di halaman Beranda.">
            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ url('/#aplikasi-online') }}" target="_blank" rel="noopener">
                    Lihat di Website
                </x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="add" href="{{ route('customize.aplikasi.online.form') }}">
                    Tambah Aplikasi
                </x-admin.tombol>
            </x-slot:aksi>

            <div class="table-responsive">
                <table id="table-app" class="table adm-tabel align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th scope="col" class="adm-kol-no">#</th>
                            <th scope="col" style="width: 64px;">Logo</th>
                            <th scope="col">Nama Aplikasi</th>
                            <th scope="col">Deskripsi Singkat</th>
                            <th scope="col">Deskripsi Lengkap</th>
                            <th scope="col" class="adm-kol-aksi text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
            integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous"></script>

    <script>
        $(function() {
            const table = $('#table-app').DataTable({
                processing: true,
                serverSide: true,
                ajax: @json(route('customize.aplikasi.online.datatable')),
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari nama atau deskripsi...'
                }),
                layout: window.ADM_DT_TATA,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'adm-kol-no' },
                    { data: 'icon_preview', name: 'icon_preview', orderable: false, searchable: false },
                    { data: 'name_formatted', name: 'name', orderable: true },
                    {
                        data: 'short_description',
                        name: 'short_description',
                        orderable: true,
                        render: function(data) {
                            return '<div class="adm-desk-pendek">' + (data ? $('<div>').text(data).html() : '—') + '</div>';
                        }
                    },
                    {
                        data: 'description',
                        name: 'description',
                        orderable: true,
                        render: function(data) {
                            return '<div class="adm-desk-panjang" title="' + (data ? $('<div>').text(data).html() : '') + '">' +
                                (data ? $('<div>').text(data).html() : '—') + '</div>';
                        }
                    },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'adm-kol-aksi text-end' }
                ]
            });

            // Konfirmasi Hapus Aplikasi Online
            $(document).on('click', '.btn-hapus-app', function(e) {
                e.preventDefault();
                const btn = $(this);
                const nama = btn.data('nama') || 'aplikasi ini';
                const url = btn.data('url');

                Swal.fire({
                    title: 'Hapus Aplikasi Online?',
                    text: `Apakah Anda yakin ingin menghapus aplikasi "${nama}"? Data dan file logo akan dihapus secara permanen.`,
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
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                table.ajax.reload(null, false);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: res.message || 'Aplikasi online berhasil dihapus.',
                                    timer: 1600,
                                    showConfirmButton: false
                                });
                            },
                            error: function(xhr) {
                                btn.prop('disabled', false);
                                const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data.';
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
        });
    </script>
@endsection
