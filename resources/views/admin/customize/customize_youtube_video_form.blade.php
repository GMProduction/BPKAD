@extends('admin.customize.base')

@section('judul', ($data ? 'Ubah' : 'Tambah') . ' Video YouTube')

@section('css')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .yt-form-grid {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 24px;
            align-items: start;
        }

        .yt-kartu {
            background: #ffffff;
            border: 1px solid var(--adm-garis-2);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 24px;
        }

        .yt-kartu__judul {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 600;
            color: var(--adm-teks);
            margin: 0 0 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--adm-garis-2);
        }

        .yt-kartu__judul .material-symbols-outlined {
            font-size: 20px;
            color: var(--adm-aksen);
        }

        .yt-player-box {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 12px;
            background: #0f172a;
            overflow: hidden;
            border: 1px solid var(--adm-garis-2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .yt-player-box iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .yt-player-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 13px;
            padding: 20px;
            text-align: center;
        }

        .yt-player-placeholder .material-symbols-outlined {
            font-size: 44px;
            color: #cbd5e1;
        }

        .yt-tips {
            background: #f8fafc;
            border: 1px solid var(--adm-garis-2);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 12.5px;
            color: var(--adm-teks-2);
            line-height: 1.5;
        }

        .yt-tips code {
            color: var(--adm-aksen);
            background: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            font-size: 11.5px;
        }

        @media (max-width: 992px) {
            .yt-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content-customize')
    <div class="adm-halaman">
        @include('admin.informasi.partials.notifikasi')

        <form action="{{ route('customize.youtube.form', $data ? ['q' => $data->id] : []) }}"
              method="POST"
              id="form-yt">
            @csrf

            <x-admin.panel :judul="($data ? 'Ubah' : 'Tambah') . ' Video YouTube'" ikon="smart_display"
                deskripsi="Masukkan tautan video YouTube atau kode embed iframe untuk ditampilkan pada galeri pemutar video di Beranda.">
                <x-slot:aksi>
                    <x-admin.tombol varian="garis" ikon="arrow_back" href="{{ route('customize.youtube') }}">
                        Kembali
                    </x-admin.tombol>
                    <x-admin.tombol varian="utama" ikon="save" type="submit" id="btn-simpan-atas">
                        {{ $data ? 'Simpan Perubahan' : 'Tambah Video' }}
                    </x-admin.tombol>
                </x-slot:aksi>

                <div class="yt-form-grid">
                    {{-- Kolom Kiri: Input URL / Iframe --}}
                    <div>
                        <div class="yt-kartu">
                            <h3 class="yt-kartu__judul">
                                <span class="material-symbols-outlined" aria-hidden="true">link</span>
                                <span>Tautan atau Kode Embed Video</span>
                            </h3>

                            <div class="mb-3">
                                <label for="input-yt-url" class="form-label fw-semibold">
                                    Tautan / URL Video YouTube <span class="text-danger">*</span>
                                </label>
                                <textarea id="input-yt-url"
                                          name="url"
                                          rows="3"
                                          class="form-control @error('url') is-invalid @enderror @error('iframe') is-invalid @enderror"
                                          placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://youtu.be/... atau kode <iframe...>"
                                          maxlength="1000"
                                          required>{{ old('url', old('iframe', $data ? $data->url : '')) }}</textarea>
                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @error('iframe')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Mendukung URL standar YouTube, tautan pendek <code>youtu.be</code>, YouTube Shorts, maupun kode tag <code>&lt;iframe&gt;</code>.
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mb-4">
                                <button type="button" class="adm-tombol adm-tombol--garis adm-tombol--kecil" id="btn-uji-yt">
                                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
                                    <span>Buka di YouTube</span>
                                </button>
                                <button type="button" class="adm-tombol adm-tombol--hantu adm-tombol--kecil" id="btn-perbarui-pratinjau">
                                    <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                                    <span>Muat Pratinjau</span>
                                </button>
                            </div>

                            <div class="yt-tips">
                                <div class="fw-semibold mb-1 text-dark">Format Tautan yang Didukung:</div>
                                <ul class="mb-0 ps-3">
                                    <li><code>https://www.youtube.com/watch?v=VIDEO_ID</code></li>
                                    <li><code>https://youtu.be/VIDEO_ID</code></li>
                                    <li><code>https://www.youtube.com/shorts/VIDEO_ID</code></li>
                                    <li><code>&lt;iframe src="https://www.youtube.com/embed/VIDEO_ID" ...&gt;&lt;/iframe&gt;</code></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Pratinjau Video & Tombol Simpan --}}
                    <div>
                        {{-- Kartu Pratinjau --}}
                        <div class="yt-kartu">
                            <h3 class="yt-kartu__judul">
                                <span class="material-symbols-outlined" aria-hidden="true">play_circle</span>
                                <span>Pratinjau Pemutar Video</span>
                            </h3>

                            <div class="yt-player-box" id="player-box">
                                <div class="yt-player-placeholder" id="player-placeholder">
                                    <span class="material-symbols-outlined" aria-hidden="true">smart_display</span>
                                    <span>Masukkan tautan YouTube di sebelah kiri untuk melihat pratinjau video di sini</span>
                                </div>
                                <iframe id="player-iframe" src="" allowfullscreen style="display: none;"></iframe>
                            </div>

                            <div class="text-center" id="box-video-id" style="display: none;">
                                <x-admin.lencana warna="merah">
                                    <span id="label-video-id">ID: -</span>
                                </x-admin.lencana>
                            </div>
                        </div>

                        {{-- Kartu Aksi Simpan --}}
                        <div class="yt-kartu">
                            <x-admin.tombol varian="utama" ikon="save" type="submit" class="w-100 mb-2" id="btn-simpan-bawah">
                                {{ $data ? 'Simpan Perubahan' : 'Tambah Video' }}
                            </x-admin.tombol>
                            <x-admin.tombol varian="garis" ikon="close" href="{{ route('customize.youtube') }}" class="w-100">
                                Batal
                            </x-admin.tombol>
                        </div>
                    </div>
                </div>
            </x-admin.panel>
        </form>
    </div>
@endsection

@section('morejs')
    <script>
        $(function() {
            // Ekstrak YouTube Video ID (11 Karakter)
            function ekstrakId(input) {
                if (!input) return null;
                input = input.trim();

                // Cek src dari iframe
                const iframeMatch = input.match(/<iframe[^>]*\s+src=["']([^"']+)["']/i);
                if (iframeMatch) {
                    input = iframeMatch[1];
                }

                // Cek pola ID YouTube
                const pattern = /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?(?:.*&)?v=|shorts\/|live\/))([a-zA-Z0-9_-]{11})/i;
                const match = input.match(pattern);
                return match ? match[1] : null;
            }

            // Perbarui Pratinjau Pemutar Video
            function perbaruiPratinjau() {
                const raw = $('#input-yt-url').val();
                const videoId = ekstrakId(raw);

                if (videoId) {
                    const embedUrl = `https://www.youtube.com/embed/${videoId}`;
                    $('#player-iframe').attr('src', embedUrl).show();
                    $('#player-placeholder').hide();
                    $('#label-video-id').text(`Video ID: ${videoId}`);
                    $('#box-video-id').show();
                } else {
                    $('#player-iframe').attr('src', '').hide();
                    $('#player-placeholder').show();
                    $('#box-video-id').hide();
                }
            }

            // Pemicu saat mengetik atau paste
            $('#input-yt-url').on('input paste change', function() {
                setTimeout(perbaruiPratinjau, 100);
            });

            $('#btn-perbarui-pratinjau').on('click', perbaruiPratinjau);

            // Buka di YouTube
            $('#btn-uji-yt').on('click', function() {
                const raw = $('#input-yt-url').val();
                const videoId = ekstrakId(raw);

                if (!videoId) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tautan Belum Valid',
                        text: 'Silakan isi tautan video YouTube yang valid terlebih dahulu.'
                    });
                    return;
                }

                window.open(`https://www.youtube.com/watch?v=${videoId}`, '_blank', 'noopener,noreferrer');
            });

            // Inisialisasi awal jika form ubah (edit)
            perbaruiPratinjau();

            // Loading state saat simpan
            $('#form-yt').on('submit', function() {
                $('#btn-simpan-atas, #btn-simpan-bawah').prop('disabled', true).html(`
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Menyimpan...
                `);
            });
        });
    </script>
@endsection
