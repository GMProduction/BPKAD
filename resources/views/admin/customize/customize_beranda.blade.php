@extends('admin.customize.base')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ==========================================================================
           Halaman Kustomisasi Sejarah (prefix: sej-)
           Sesuai AGENTS.md: putih bersih, aksen oranye, tanpa border-left tebal.
           ========================================================================== */

        /* ---------- Tips Info ---------- */
        .sej-tips {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            background: var(--adm-latar, #f8fafc);
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--adm-teks-2, #64748b);
        }

        .sej-tips .material-symbols-outlined {
            font-size: 20px;
            color: var(--adm-aksen, #ff4400);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .sej-tips strong {
            color: var(--adm-teks, #1e293b);
        }

        /* ---------- Tata Letak 2 Kolom (Editor + Pratinjau) ---------- */
        .sej-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 991px) {
            .sej-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---------- Area Form Editor ---------- */
        .sej-form-card {
            background: #fff;
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            border-radius: 12px;
            padding: 20px;
        }

        .sej-label-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }

        .sej-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--adm-teks, #1e293b);
            white-space: nowrap;
        }

        .sej-label-wajib {
            color: #dc2626;
            margin-left: 2px;
        }

        .sej-textarea {
            width: 100%;
            min-height: 280px;
            padding: 14px 16px;
            font-family: inherit;
            font-size: 14.5px;
            line-height: 1.75;
            color: var(--adm-teks, #1e293b);
            background: #fff;
            border: 1px solid var(--adm-garis-2, #cbd5e1);
            border-radius: 10px;
            resize: vertical;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .sej-textarea:focus {
            outline: none;
            border-color: var(--adm-aksen, #ff4400);
            box-shadow: 0 0 0 3px rgba(255, 68, 0, .12);
        }

        .sej-meta-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
            font-size: 13px;
            color: var(--adm-teks-2, #64748b);
        }

        .sej-hitung {
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .sej-hitung span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .sej-bantuan {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px dashed var(--adm-garis-2, #e2e8f0);
            font-size: 12.5px;
            color: var(--adm-teks-2, #64748b);
            line-height: 1.5;
        }

        .sej-aksi-bawah {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--adm-garis-2, #e2e8f0);
        }

        /* ---------- Kolom Pratinjau ---------- */
        .sej-pratinjau-wadah {
            position: sticky;
            top: 20px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .sej-kartu-preview {
            background: #fff;
            border: 1px solid var(--adm-garis-2, #e2e8f0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
        }

        .sej-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: var(--adm-latar, #f8fafc);
            border-bottom: 1px solid var(--adm-garis-2, #e2e8f0);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--adm-teks, #334155);
        }

        .sej-preview-header-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .sej-preview-header-label .material-symbols-outlined {
            font-size: 17px;
            color: var(--adm-aksen, #ff4400);
        }

        .sej-preview-tag {
            font-size: 11px;
            font-weight: 500;
            padding: 2px 8px;
            border-radius: 999px;
            background: #e2e8f0;
            color: #475569;
        }

        /* Pratinjau Gaya Halaman Sejarah Publik */
        .sej-preview-konten-web {
            padding: 16px;
            max-height: 240px;
            overflow-y: auto;
            font-size: 14px;
            line-height: 1.75;
            color: #1f2937;
            background: #ffffff;
            white-space: pre-wrap;
            word-break: break-word;
        }

        /* Pratinjau Gaya Footer Website */
        .sej-preview-footer {
            padding: 16px;
            background: #090541;
            color: rgba(255, 255, 255, .8);
            font-size: 12.5px;
            line-height: 1.6;
        }

        .sej-preview-footer-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .sej-preview-footer-brand img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        .sej-preview-footer-text {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 6;
            overflow: hidden;
            color: rgba(255, 255, 255, .78);
            margin-bottom: 8px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .sej-preview-footer-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #ff8c42;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .sej-preview-kosong {
            color: #94a3b8;
            font-style: italic;
        }
    </style>
@endsection

@section('content-customize')
    @include('admin.informasi.partials.notifikasi')

    <div class="adm-halaman">
        <x-admin.pengingat-halaman />

        <x-admin.panel judul="Sejarah BPKAD" ikon="history_edu"
            deskripsi="Teks sejarah singkat BPKAD Kota Surakarta yang ditampilkan pada halaman Profil Sejarah dan ringkasan di footer website.">
            <x-slot:aksi>
                <x-admin.tombol varian="garis" ikon="open_in_new" href="{{ route('sejarah') }}" target="_blank"
                    rel="noopener">Lihat di Website</x-admin.tombol>
                <x-admin.tombol varian="utama" ikon="save" type="submit" form="form-sejarah" id="sej-btn-simpan-atas">
                    Simpan Perubahan
                </x-admin.tombol>
            </x-slot:aksi>

            {{-- Tips & Info Penempatan --}}
            <div class="sej-tips">
                <span class="material-symbols-outlined" aria-hidden="true">info</span>
                <div>
                    <strong>Penempatan Teks:</strong> Teks sejarah ini ditampilkan secara lengkap pada halaman publik
                    <strong>Profil &rarr; Sejarah</strong> (<a href="{{ route('sejarah') }}" target="_blank"
                        rel="noopener" class="text-decoration-underline" style="color:inherit">buka tautan</a>).
                    Sebagian teks awal juga diambil otomatis untuk ringkasan pengantar di bagian footer seluruh halaman website.
                </div>
            </div>

            <div class="sej-grid">
                {{-- Kolom Kiri: Form Teks --}}
                <div class="sej-form-card">
                    <form id="form-sejarah" method="POST" action="{{ route('customize.home.simpan') }}">
                        @csrf

                        <div class="sej-label-wrapper">
                            <label for="sej-input" class="sej-label">
                                Teks Sejarah BPKAD <span class="sej-label-wajib" title="Wajib diisi">*</span>
                            </label>
                            <span id="sej-status-perubahan" class="badge bg-light text-muted border" style="font-weight: normal; font-size: 11.5px;">
                                Belum diubah
                            </span>
                        </div>

                        <textarea name="history" id="sej-input" class="sej-textarea" rows="11"
                            placeholder="Tuliskan sejarah BPKAD Kota Surakarta di sini..." required>{{ old('history', $data->history ?? '') }}</textarea>

                        <div class="sej-meta-bar">
                            <div class="sej-hitung">
                                <span><strong id="sej-char-count">0</strong> karakter</span>
                                <span>&middot;</span>
                                <span><strong id="sej-word-count">0</strong> kata</span>
                                <span>&middot;</span>
                                <span id="sej-read-time">±1 menit baca</span>
                            </div>

                            <button type="button" class="btn btn-sm btn-link text-decoration-none text-muted p-0"
                                id="sej-btn-reset" title="Kembalikan ke teks sebelum diubah" style="font-size: 12.5px;">
                                <span class="material-symbols-outlined" style="font-size: 15px; vertical-align: -2px;">restart_alt</span> Reset Teks
                            </button>
                        </div>

                        <div class="sej-bantuan">
                            <span class="material-symbols-outlined" style="font-size: 15px; vertical-align: -2px; color: var(--adm-aksen);">lightbulb</span>
                            <strong>Tips penulisan:</strong> Tekan <kbd>Enter</kbd> dua kali untuk membuat paragraf baru.
                            Paragraf dan baris baru akan tersusun rapi secara otomatis di halaman website.
                        </div>

                        <div class="sej-aksi-bawah">
                            <x-admin.tombol varian="utama" ikon="save" type="submit" form="form-sejarah" id="sej-btn-simpan-bawah">
                                Simpan Perubahan
                            </x-admin.tombol>
                        </div>
                    </form>
                </div>

                {{-- Kolom Kanan: Pratinjau Tampilan Publik --}}
                <div class="sej-pratinjau-wadah">
                    {{-- Pratinjau 1: Halaman Sejarah Publik --}}
                    <div class="sej-kartu-preview">
                        <div class="sej-preview-header">
                            <span class="sej-preview-header-label">
                                <span class="material-symbols-outlined">visibility</span>
                                Pratinjau Halaman Profil
                            </span>
                            <span class="sej-preview-tag">Profil &rarr; Sejarah</span>
                        </div>
                        <div class="sej-preview-konten-web" id="sej-preview-web">
                            <span class="sej-preview-kosong">Teks pratinjau akan muncul di sini...</span>
                        </div>
                    </div>

                    {{-- Pratinjau 2: Footer Website --}}
                    <div class="sej-kartu-preview">
                        <div class="sej-preview-header">
                            <span class="sej-preview-header-label">
                                <span class="material-symbols-outlined">call_to_action</span>
                                Pratinjau Ringkasan Footer
                            </span>
                            <span class="sej-preview-tag">Maks 6 baris</span>
                        </div>
                        <div class="sej-preview-footer">
                            <div class="sej-preview-footer-brand">
                                <img src="{{ asset('assets/local/logosurakarta.png') }}" alt="" width="20" height="20">
                                <span>BPKAD Kota Surakarta</span>
                            </div>
                            <div class="sej-preview-footer-text" id="sej-preview-footer">
                                <span class="sej-preview-kosong" style="color: rgba(255,255,255,.45)">Ringkasan footer akan muncul di sini...</span>
                            </div>
                            <span class="sej-preview-footer-link">
                                Baca sejarah selengkapnya &rarr;
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </x-admin.panel>
    </div>
@endsection

@section('morejs')
    <script>
        (function() {
            'use strict';

            const textarea = document.getElementById('sej-input');
            const previewWeb = document.getElementById('sej-preview-web');
            const previewFooter = document.getElementById('sej-preview-footer');
            const charCount = document.getElementById('sej-char-count');
            const wordCount = document.getElementById('sej-word-count');
            const readTime = document.getElementById('sej-read-time');
            const statusPerubahan = document.getElementById('sej-status-perubahan');
            const btnReset = document.getElementById('sej-btn-reset');
            const form = document.getElementById('form-sejarah');
            const btnSimpanAtas = document.getElementById('sej-btn-simpan-atas');
            const btnSimpanBawah = document.getElementById('sej-btn-simpan-bawah');

            if (!textarea) return;

            const originalText = textarea.value;
            let formSubmitted = false;

            function update() {
                const val = textarea.value;
                const trimmed = val.trim();

                // Hitung karakter & kata
                const chars = val.length;
                const words = trimmed ? trimmed.split(/\s+/).length : 0;
                charCount.textContent = chars.toLocaleString('id-ID');
                wordCount.textContent = words.toLocaleString('id-ID');

                // Estimasi waktu baca (rata-rata 200 kata/menit)
                const mins = Math.max(1, Math.ceil(words / 200));
                readTime.textContent = '±' + mins + ' menit baca';

                // Status perubahan
                if (val !== originalText) {
                    statusPerubahan.textContent = 'Ada perubahan (belum disimpan)';
                    statusPerubahan.className = 'badge bg-warning text-dark border';
                } else {
                    statusPerubahan.textContent = 'Sesuai data tersimpan';
                    statusPerubahan.className = 'badge bg-light text-muted border';
                }

                // Update pratinjau halaman web
                if (trimmed) {
                    previewWeb.textContent = val;
                    previewFooter.textContent = val;
                } else {
                    previewWeb.innerHTML = '<span class="sej-preview-kosong">Teks belum diisi. Informasi sejarah akan kosong di website.</span>';
                    previewFooter.innerHTML = '<span class="sej-preview-kosong" style="color: rgba(255,255,255,.45)">Teks belum diisi.</span>';
                }
            }

            textarea.addEventListener('input', update);
            update();

            // Tombol Reset ke teks awal
            btnReset.addEventListener('click', function() {
                if (textarea.value !== originalText) {
                    if (confirm('Kembalikan teks ke isi sebelum Anda mengubahnya?')) {
                        textarea.value = originalText;
                        update();
                        textarea.focus();
                    }
                }
            });

            // Status loading saat submit
            form.addEventListener('submit', function(e) {
                const val = textarea.value.trim();
                if (!val) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Teks sejarah wajib diisi',
                        text: 'Silakan ketikkan sejarah singkat BPKAD Kota Surakarta sebelum menyimpan.'
                    });
                    textarea.focus();
                    return;
                }

                formSubmitted = true;
                if (btnSimpanAtas) {
                    btnSimpanAtas.disabled = true;
                    btnSimpanAtas.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                }
                if (btnSimpanBawah) {
                    btnSimpanBawah.disabled = true;
                    btnSimpanBawah.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';
                }
            });

            // Peringatan saat meninggalkan halaman dengan perubahan yang belum disimpan
            window.addEventListener('beforeunload', function(e) {
                if (!formSubmitted && textarea.value !== originalText) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        })();
    </script>
@endsection
