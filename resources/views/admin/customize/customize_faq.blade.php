@extends('admin.base')

@section('title', 'Kustomisasi FAQ')

@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .faq-adm-pertanyaan {
            font-weight: 600;
            color: var(--adm-teks);
            font-size: 14px;
            line-height: 1.45;
            margin-bottom: 4px;
        }

        .faq-adm-jawaban {
            color: var(--adm-teks-2);
            font-size: 13.5px;
            line-height: 1.6;
            max-height: 90px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            white-space: pre-line;
        }

        .faq-adm-jawaban-full {
            max-height: none;
            -webkit-line-clamp: unset;
        }

        .faq-adm-toggle-jawab {
            display: inline-block;
            font-size: 12px;
            color: var(--adm-aksen);
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            margin-top: 4px;
        }

        .faq-adm-toggle-jawab:hover {
            text-decoration: underline;
        }
    </style>
@endsection

@section('content')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Frequently Asked Questions (FAQ)" ikon="quiz"
            deskripsi="Kelola daftar tanya jawab umum seputar BPKAD Kota Surakarta yang ditampilkan pada menu publik /faq."
            tanpa-jarak>

            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('faq') }}" target="_blank"
                    rel="noopener">
                    Lihat di Website
                </x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="add" type="button" id="btn-tambah-faq">
                    Tambah FAQ
                </x-admin.tombol>
            </x-slot:aksi>

            <div class="p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table align-middle adm-tabel w-100" id="table-faq">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="width: 35%;">Pertanyaan</th>
                                <th>Jawaban</th>
                                <th style="width: 100px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- DataTables Server-Side --}}
                        </tbody>
                    </table>
                </div>
            </div>

        </x-admin.panel>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL FORM TAMBAH / UBAH FAQ                             --}}
    {{-- ======================================================== --}}
    <div class="modal fade adm-modal" id="modalFormFaq" tabindex="-1" aria-labelledby="modalFormFaqJudul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFormFaqJudul">Tambah Data FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formFaq" method="POST" action="{{ route('customize.faq') }}">
                    @csrf
                    <input type="hidden" id="faq-id" name="id" value="">

                    <div class="modal-body">
                        {{-- Pertanyaan --}}
                        <div class="mb-3">
                            <label for="faq-question" class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="faq-question" name="question" rows="3"
                                placeholder="Contoh: Bagaimana Prosedur Penerbitan SP2D di BPKAD Kota Surakarta?" required></textarea>
                            <div class="form-text">Tuliskan pertanyaan umum yang sering ditanyakan masyarakat atau OPD. Maksimal 500 karakter.</div>
                        </div>

                        {{-- Jawaban --}}
                        <div class="mb-3">
                            <label for="faq-answer" class="form-label fw-semibold">Jawaban Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="faq-answer" name="answer" rows="6"
                                placeholder="Tuliskan jawaban yang jelas dan informatif disini..." required></textarea>
                            <div class="form-text">Tuliskan jawaban penjelasan. Baris baru (enter) akan otomatis dipertahankan di tampilan publik. Maksimal 5.000 karakter.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <x-admin.tombol varian="garis" type="button" data-bs-dismiss="modal">Batal</x-admin.tombol>
                        <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-submit-faq">Simpan</x-admin.tombol>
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
            const modalFormFaq = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalFormFaq'));

            // ========================================================
            // 1. DATATABLES INITIALIZATION
            // ========================================================
            const table = $('#table-faq').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('customize.faq.datatable') }}',
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    searchPlaceholder: 'Cari pertanyaan atau jawaban FAQ...',
                    emptyTable: 'Belum ada data FAQ.'
                }),
                layout: window.ADM_DT_TATA,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center text-muted small' },
                    {
                        data: 'question',
                        name: 'question',
                        render: function (data) {
                            return '<div class="faq-adm-pertanyaan">' + data + '</div>';
                        }
                    },
                    {
                        data: 'answer',
                        name: 'answer',
                        render: function (data) {
                            if (!data) return '<span class="text-muted">-</span>';
                            const isLong = data.length > 180;
                            let html = '<div class="faq-adm-jawaban">' + data + '</div>';
                            if (isLong) {
                                html += '<a href="javascript:void(0)" class="faq-adm-toggle-jawab">Selengkapnya</a>';
                            }
                            return html;
                        }
                    },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[0, 'desc']]
            });

            // Toggle baca selengkapnya pada jawaban panjang
            $(document).on('click', '.faq-adm-toggle-jawab', function (e) {
                e.preventDefault();
                const wrap = $(this).prev('.faq-adm-jawaban');
                if (wrap.hasClass('faq-adm-jawaban-full')) {
                    wrap.removeClass('faq-adm-jawaban-full');
                    $(this).text('Selengkapnya');
                } else {
                    wrap.addClass('faq-adm-jawaban-full');
                    $(this).text('Tutup');
                }
            });

            // ========================================================
            // 2. MODAL TAMBAH & UBAH
            // ========================================================
            $('#btn-tambah-faq').on('click', function () {
                $('#formFaq')[0].reset();
                $('#faq-id').val('');
                $('#modalFormFaqJudul').text('Tambah Data FAQ');
                modalFormFaq.show();
            });

            $(document).on('click', '.btn-edit-faq', function () {
                const id = $(this).data('id');
                const question = $(this).data('question');
                const answer = $(this).data('answer');

                $('#formFaq')[0].reset();
                $('#faq-id').val(id);
                $('#modalFormFaqJudul').text('Ubah Data FAQ');
                $('#faq-question').val(question);
                $('#faq-answer').val(answer);

                modalFormFaq.show();
            });

            // Submit Form via AJAX
            $('#formFaq').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btn-submit-faq');
                btn.prop('disabled', true);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function (res) {
                        modalFormFaq.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Data FAQ berhasil disimpan.',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            table.ajax.reload(null, false);
                        });
                    },
                    error: function (xhr) {
                        let msg = 'Gagal menyimpan data FAQ.';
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
            // 3. HAPUS FAQ
            // ========================================================
            $(document).on('click', '.btn-drop-faq', function () {
                const id = $(this).data('id');
                const question = $(this).data('question');

                Swal.fire({
                    title: 'Hapus FAQ?',
                    html: `Pertanyaan <strong>"${question}"</strong> akan dihapus permanen.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626'
                }).then(res => {
                    if (res.isConfirmed) {
                        $.ajax({
                            url: `/admin/kustomisasi-faq/destroy/${id}`,
                            type: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            success: function (resp) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: resp.message || 'Data FAQ berhasil dihapus.',
                                    timer: 1200,
                                    showConfirmButton: false
                                }).then(() => {
                                    table.ajax.reload(null, false);
                                });
                            },
                            error: function (xhr) {
                                let msg = 'Gagal menghapus data FAQ.';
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
