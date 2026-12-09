@extends('admin.customize.base')

@section('judul', 'Video YouTube')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
          integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .yt-thumb-box {
            position: relative;
            width: 96px;
            aspect-ratio: 16 / 9;
            border-radius: 8px;
            background: #0f172a;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .1);
            flex-shrink: 0;
        }

        .yt-thumb-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .2s ease;
        }

        .yt-thumb-box:hover img {
            transform: scale(1.06);
        }

        .yt-play-icon {
            position: absolute;
            font-size: 26px;
            color: rgba(255, 255, 255, .9);
            text-shadow: 0 1px 4px rgba(0, 0, 0, .5);
            pointer-events: none;
        }

        .yt-thumb-box--kosong {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .yt-thumb-box--kosong .material-symbols-outlined {
            font-size: 28px;
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Video YouTube" ikon="smart_display"
            deskripsi="Kelola daftar video YouTube BPKAD Kota Surakarta yang ditampilkan pada galeri pemutar video di halaman Beranda.">
            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ url('/#video') }}" target="_blank" rel="noopener">
                    Lihat di Website
                </x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="add" href="{{ route('customize.youtube.form') }}">
                    Tambah Video
                </x-admin.tombol>
            </x-slot:aksi>

            <div class="table-responsive">
                <table id="table-yt" class="table adm-tabel align-middle mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th scope="col" class="adm-kol-no">#</th>
                            <th scope="col" style="width: 110px;">Thumbnail</th>
                            <th scope="col">ID &amp; Tautan Embed Video</th>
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
            const table = $('#table-yt').DataTable({
                processing: true,
                serverSide: true,
                ajax: @json(route('customize.youtube.datatable')),
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari tautan video...'
                }),
                layout: window.ADM_DT_TATA,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'adm-kol-no' },
                    { data: 'thumbnail_preview', name: 'thumbnail_preview', orderable: false, searchable: false },
                    { data: 'video_info', name: 'url', orderable: true },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'adm-kol-aksi text-end' }
                ]
            });

            // Konfirmasi Hapus Video
            $(document).on('click', '.btn-hapus-video', function(e) {
                e.preventDefault();
                const btn = $(this);
                const url = btn.data('url');

                Swal.fire({
                    title: 'Hapus Video YouTube?',
                    text: 'Video ini akan dihapus dari pemutar video di halaman Beranda website.',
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
                                    text: res.message || 'Video YouTube berhasil dihapus.',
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
