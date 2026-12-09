@extends('admin.base')
@section('css')
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.css" rel="stylesheet"
        integrity="sha384-oy6ZmHnH9nTuDaccEOUPX5BSJbGKwDpz3u3XiFJBdNXDpAAZh28v/4zfMCU7o63p" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .art-judul {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .art-thumb {
            flex: none;
            width: 64px;
            height: 42px;
            border-radius: 8px;
            object-fit: cover;
            background: #eef1f5;
            border: 1px solid #e5e7eb;
        }

        .art-thumb--kosong {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
        }

        .art-thumb--kosong .material-symbols-outlined {
            font-size: 20px;
        }

        .art-judul__teks {
            min-width: 0;
        }

        .art-judul__teks .adm-tabel__nama {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            line-height: 1.4;
        }

        .art-lencana {
            display: flex;
            gap: 4px;
            margin-top: 4px;
            flex-wrap: wrap;
        }

        /* ---------- Bilah filter ---------- */
        /* HP: 2 kolom (cari & tanggal selebar penuh) · tablet/laptop kecil: 4 kolom · layar lebar: 1 baris */
        .art-filter {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: end;
            gap: 12px;
            padding: 16px 20px 4px;
        }

        .art-filter__item {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .art-filter__item--cari,
        .art-filter__item--tanggal {
            grid-column: span 2;
        }

        @media (min-width: 577px) {
            .art-filter {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (min-width: 1280px) {
            .art-filter {
                grid-template-columns: minmax(0, 1.4fr) minmax(0, 2.1fr) repeat(3, minmax(0, 1fr)) auto;
            }

            .art-filter__item--cari,
            .art-filter__item--tanggal {
                grid-column: auto;
            }
        }

        .art-filter label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin: 0;
        }

        .art-filter__rentang {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #94a3b8;
        }

        .art-filter__rentang .art-filter__input {
            flex: 1 1 0;
            min-width: 0;
        }

        .art-filter__input {
            width: 100%;
            height: 38px;
            border: 1px solid #d5dbe3;
            border-radius: 10px;
            background-color: #fff;
            font-size: 13.5px;
            color: #1e293b;
            padding: 6px 10px;
            outline: none;
        }

        .art-filter__input:focus {
            border-color: var(--adm-aksen);
            box-shadow: 0 0 0 3px var(--adm-aksen-lembut);
        }

        .art-filter__input--cari {
            padding-left: 34px;
            background: #fff url("data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.2' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cpath d='m20 20-3.5-3.5'/%3E%3C/svg%3E") no-repeat 11px center;
        }

        .art-filter__pilih {
            appearance: none;
            padding-right: 30px;
            background: #fff url("data:image/svg+xml;utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 11px center;
            cursor: pointer;
        }

        /* filter yang sedang dipakai diberi latar lembut agar mudah terlihat */
        .art-filter__input.aktif {
            border-color: #ffb48f;
            background-color: var(--adm-aksen-lembut);
        }

        .art-reset-tautan {
            border: 0;
            background: none;
            padding: 0;
            font: inherit;
            font-weight: 600;
            color: var(--adm-aksen);
            text-decoration: underline;
            cursor: pointer;
        }

        .art-filter [hidden] {
            display: none !important;
        }

        .art-filter .adm-tombol {
            height: 38px;
        }

        /* Pencarian bawaan DataTables diganti bilah filter di atas */
        #artikel-panel .dt-container>.row:first-child:has(.dt-layout-table) {
            padding: 0;
        }

        @media (max-width: 576px) {
            .art-filter {
                padding: 14px 16px 4px;
                gap: 10px;
            }

            .art-filter__item--reset .adm-tombol {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman" id="artikel-panel">
        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Daftar Artikel" ikon="newspaper" tanpa-jarak
            deskripsi="Berita & artikel yang tampil di halaman Beranda dan Artikel website.">
            <x-slot:aksi>
                <x-admin.tombol varian="utama" ikon="add" href="{{ route('admin.article.form') }}">Tambah Artikel</x-admin.tombol>
            </x-slot:aksi>

            <form class="art-filter" id="art-filter" role="search" aria-label="Filter artikel" onsubmit="return false">
                <div class="art-filter__item art-filter__item--cari">
                    <label for="f-cari">Cari</label>
                    <input type="search" id="f-cari" class="art-filter__input art-filter__input--cari"
                        placeholder="Judul artikel..." autocomplete="off">
                </div>
                <div class="art-filter__item art-filter__item--tanggal">
                    <label for="f-dari">Tanggal</label>
                    <div class="art-filter__rentang">
                        <input type="date" id="f-dari" class="art-filter__input" aria-label="Dari tanggal" max="{{ date('Y-m-d') }}">
                        <span aria-hidden="true">–</span>
                        <input type="date" id="f-sampai" class="art-filter__input" aria-label="Sampai tanggal" max="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="art-filter__item">
                    <label for="f-jenis">Jenis</label>
                    <select id="f-jenis" class="art-filter__input art-filter__pilih">
                        <option value="">Semua</option>
                        <option value="2">Ketik artikel</option>
                        <option value="1">Link</option>
                    </select>
                </div>
                <div class="art-filter__item">
                    <label for="f-headline">Headline</label>
                    <select id="f-headline" class="art-filter__input art-filter__pilih">
                        <option value="">Semua</option>
                        <option value="1">Headline</option>
                        <option value="0">Bukan headline</option>
                    </select>
                </div>
                <div class="art-filter__item">
                    <label for="f-cover">Cover</label>
                    <select id="f-cover" class="art-filter__input art-filter__pilih">
                        <option value="">Semua</option>
                        <option value="ada">Ada cover</option>
                        <option value="tanpa">Tanpa cover</option>
                    </select>
                </div>
                <div class="art-filter__item art-filter__item--reset">
                    <x-admin.tombol varian="garis" ikon="filter_alt_off" type="button" id="f-reset" hidden>Reset</x-admin.tombol>
                </div>
            </form>

            <table id="table" class="adm-tabel">
                <thead>
                    <tr>
                        <th class="adm-kol-no">#</th>
                        <th>Judul Artikel</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th class="adm-kol-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-2.3.2/datatables.min.js"
        integrity="sha384-F5wD4YVHPFcdPbOt91vfXz6ZUTjeWsy4mJlvR4duPvlQdnq704Bh6DxV1BJy3gA2" crossorigin="anonymous">
    </script>
    <script>
        (function() {
            // Escape teks dari data sebelum dimasukkan ke HTML (cegah XSS)
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));
            const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober',
                'November', 'Desember'
            ];
            const formatTanggal = (t) => {
                const m = /^(\d{4})-(\d{2})-(\d{2})/.exec(t || '');
                return m ? (+m[3]) + ' ' + BULAN[+m[2] - 1] + ' ' + m[1] : null;
            };
            const ikonTombol = (varian, ikon, label, atribut) =>
                '<button type="button" class="adm-tombol adm-tombol--' + varian + ' adm-tombol--kecil adm-tombol--ikon" ' +
                'aria-label="' + esc(label) + '" title="' + esc(label) + '" ' + atribut + '>' +
                '<span class="material-symbols-outlined" aria-hidden="true">' + ikon + '</span></button>';
            const ikonTautan = (varian, ikon, label, href, baru) =>
                '<a href="' + esc(href) + '" class="adm-tombol adm-tombol--' + varian + ' adm-tombol--kecil adm-tombol--ikon" ' +
                'aria-label="' + esc(label) + '" title="' + esc(label) + '"' + (baru ? ' target="_blank" rel="noopener"' : '') + '>' +
                '<span class="material-symbols-outlined" aria-hidden="true">' + ikon + '</span></a>';

            // ---------- Filter ----------
            const KUNCI = 'adm-artikel-filter';
            const el = {
                cari: document.getElementById('f-cari'),
                dari: document.getElementById('f-dari'),
                sampai: document.getElementById('f-sampai'),
                jenis: document.getElementById('f-jenis'),
                headline: document.getElementById('f-headline'),
                cover: document.getElementById('f-cover'),
            };
            const reset = document.getElementById('f-reset');
            const HARI_INI = el.dari.getAttribute('max');

            // Pulihkan filter terakhir (mis. setelah kembali dari halaman ubah artikel) — hanya selama tab terbuka
            let simpanan = {};
            try {
                simpanan = JSON.parse(sessionStorage.getItem(KUNCI) || '{}') || {};
            } catch (e) {}
            Object.keys(el).forEach((k) => {
                if (typeof simpanan[k] === 'string') el[k].value = simpanan[k];
            });

            const nilaiFilter = () => {
                const f = {};
                Object.keys(el).forEach((k) => f[k] = el[k].value.trim());
                return f;
            };

            function tandaiFilter() {
                const f = nilaiFilter();
                let aktif = 0;
                Object.keys(el).forEach((k) => {
                    el[k].classList.toggle('aktif', !!f[k] && k !== 'cari');
                    if (f[k]) aktif++;
                });
                reset.hidden = aktif === 0;
                // batasi rentang tanggal agar "dari" tidak melewati "sampai"
                el.sampai.min = f.dari || '';
                el.dari.max = f.sampai || HARI_INI;
                try {
                    sessionStorage.setItem(KUNCI, JSON.stringify(f));
                } catch (e) {}
            }

            const tabel = $('#table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('admin.article.datatable')),
                    data: (d) => {
                        const f = nilaiFilter();
                        d.dari = f.dari;
                        d.sampai = f.sampai;
                        d.jenis = f.jenis;
                        d.headline = f.headline;
                        d.cover = f.cover;
                    }
                },
                search: {
                    search: el.cari.value.trim()
                },
                language: Object.assign({}, window.ADM_DT_BAHASA, {
                    processing: 'Memuat...',
                    zeroRecords: 'Tidak ada artikel yang cocok dengan filter.',
                    infoFiltered: '(disaring dari _MAX_ artikel)'
                }),
                layout: Object.assign({}, window.ADM_DT_TATA, {
                    topStart: null,
                    topEnd: null
                }),
                order: [
                    [3, 'desc']
                ],
                // Saat filter dipakai & hasilnya kosong, beri pesan yang jelas (bukan "Belum ada data")
                drawCallback: function() {
                    const kosong = this.api().table().body().querySelector('td.dt-empty');
                    if (kosong && !reset.hidden) {
                        kosong.innerHTML = 'Tidak ada artikel yang cocok dengan filter. ' +
                            '<button type="button" class="art-reset-tautan" data-reset-filter>Reset filter</button>';
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'adm-kol-no',
                        render: (d, t, r, meta) => meta.settings._iDisplayStart + meta.row + 1
                    },
                    {
                        data: 'title',
                        name: 'title',
                        render: function(d, t, r) {
                            if (t !== 'display') return d;
                            const thumb = r.url_cover ?
                                '<img class="art-thumb" src="' + esc(r.url_cover) + '" alt="" loading="lazy" data-no-fallback onerror="this.outerHTML=\'<span class=&quot;art-thumb art-thumb--kosong&quot;><span class=&quot;material-symbols-outlined&quot;>image</span></span>\'">' :
                                '<span class="art-thumb art-thumb--kosong"><span class="material-symbols-outlined" aria-hidden="true">image</span></span>';
                            let lencana = '';
                            if (Number(r.is_highline) === 1) lencana += '<span class="adm-lencana adm-lencana--oranye"><span class="material-symbols-outlined" aria-hidden="true">star</span>Headline</span>';
                            if (Number(r.type_article) === 1) lencana += '<span class="adm-lencana adm-lencana--biru"><span class="material-symbols-outlined" aria-hidden="true">link</span>Link</span>';
                            return '<div class="art-judul">' + thumb + '<div class="art-judul__teks"><span class="adm-tabel__nama">' +
                                esc(d) + '</span>' + (lencana ? '<div class="art-lencana">' + lencana + '</div>' : '') + '</div></div>';
                        }
                    },
                    {
                        data: 'autor.name',
                        name: 'autor.name',
                        defaultContent: '',
                        render: (d, t) => t === 'display' ? (d ? esc(d) : '<span class="text-muted">—</span>') : (d ?? '')
                    },
                    {
                        data: 'date',
                        name: 'date',
                        searchable: false,
                        render: function(d, t) {
                            if (t !== 'display') return d;
                            const f = formatTanggal(d);
                            return f ? esc(f) : '<span class="adm-lencana adm-lencana--merah">Tanpa tanggal</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'adm-kol-aksi',
                        render: function(d, t, r) {
                            return (r.url_lihat ? ikonTautan('hantu', 'visibility', 'Lihat "' + r.title + '" di website', r.url_lihat, true) : '') +
                                ikonTautan('hantu', 'edit', 'Ubah "' + r.title + '"', r.url_ubah, false) +
                                ikonTombol('hantu-bahaya', 'delete', 'Hapus "' + r.title + '"', 'data-hapus="' + esc(r.id) + '"');
                        }
                    }
                ]
            });

            tandaiFilter();

            let jedaCari;
            el.cari.addEventListener('input', () => {
                clearTimeout(jedaCari);
                jedaCari = setTimeout(() => {
                    tandaiFilter();
                    tabel.search(el.cari.value.trim()).draw();
                }, 350);
            });
            ['dari', 'sampai', 'jenis', 'headline', 'cover'].forEach((k) => {
                el[k].addEventListener('change', () => {
                    tandaiFilter();
                    tabel.draw();
                });
            });
            reset.addEventListener('click', () => {
                Object.keys(el).forEach((k) => el[k].value = '');
                tandaiFilter();
                tabel.search('').draw();
                el.cari.focus();
            });
            $(document).on('click', '[data-reset-filter]', () => reset.click());

            $(document).on('click', '[data-hapus]', function() {
                const id = this.dataset.hapus;
                const judul = tabel.row($(this).closest('tr')).data()?.title || 'artikel ini';
                Swal.fire({
                    title: 'Hapus artikel?',
                    text: '"' + judul + '" akan dihapus permanen beserta cover-nya.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    $.post(@json(url('admin/artikel/destroy')) + '/' + encodeURIComponent(id), {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        })
                        .done(() => {
                            tabel.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                text: 'Artikel dihapus.',
                                timer: 1400,
                                showConfirmButton: false
                            });
                        })
                        .fail((xhr) => Swal.fire({
                            icon: 'error',
                            text: (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus artikel.'
                        }));
                });
            });
        })();
    </script>
@endsection
