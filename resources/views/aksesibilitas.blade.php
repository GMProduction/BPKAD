@extends('base')

@section('css')
    <style>
        .aks-page {
            max-width: 960px;
            margin: 0 auto;
            padding: 56px 24px 64px;
            color: #1f2937;
            line-height: 1.75;
            font-size: 16px;
        }

        .aks-page h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0b3a6e;
            margin: 40px 0 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #e5e7eb;
        }

        .aks-page h2:first-child {
            margin-top: 0;
        }

        .aks-page p {
            margin: 0 0 16px;
        }

        .aks-page ul {
            margin: 0 0 16px;
            padding-left: 24px;
            list-style: disc;
        }

        .aks-page ul li {
            margin-bottom: 8px;
        }

        .aks-page ul.aks-kontak {
            list-style: none;
            padding-left: 0;
        }

        .aks-page kbd {
            display: inline-block;
            min-width: 28px;
            padding: 2px 8px;
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.9em;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            color: #111827;
            background: #f3f4f6;
            border: 1px solid #9ca3af;
            border-bottom-width: 3px;
            border-radius: 6px;
            box-shadow: none;
        }

        .aks-page .aks-catatan {
            margin-top: 40px;
            font-size: 0.875rem;
            color: #4b5563;
        }

        .aks-judul h1,
        .aks-judul p {
            text-shadow: 0 2px 6px rgba(0, 0, 0, .85), 0 0 18px rgba(0, 0, 0, .6);
        }

        .aks-judul h1 {
            margin: 0 0 8px;
        }

        @media (max-width: 640px) {
            .aks-page {
                padding: 36px 16px 48px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text aks-judul">
                <h1 class="font-bold text-white text-4xl">Pernyataan Aksesibilitas</h1>
                <p class="font-bold text-white">BPKAD Kota Surakarta</p>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/visimisi.png') }}" alt=""
            style="object-position: center top;" />
    </div>

    <section class="aks-page">

        <h2>Komitmen Kami</h2>
        <p>
            Badan Pengelolaan Keuangan dan Aset Daerah (BPKAD) Kota Surakarta berkomitmen agar website ini dapat
            diakses oleh semua orang, termasuk penyandang disabilitas, sesuai amanat Undang-Undang Nomor 8 Tahun 2016
            tentang Penyandang Disabilitas. Website ini kami kembangkan dengan mengacu pada pedoman
            <em>Web Content Accessibility Guidelines</em> (WCAG) 2.1 tingkat AA.
        </p>

        <h2>Menu Aksesibilitas</h2>
        <p>
            Tekan tombol bulat bergambar orang di pojok kanan bawah layar, atau tekan <kbd>Alt</kbd> + <kbd>A</kbd> pada keyboard. Fitur yang tersedia:
        </p>
        <ul>
            <li><strong>Pembaca Teks</strong> &mdash; membacakan isi halaman dengan suara berbahasa Indonesia. Anda
                juga bisa memilih <em>Klik untuk Dibacakan</em> lalu mengeklik teks yang ingin didengar, atau
                menyorot teks lalu menekan <em>Baca Halaman</em>. Kecepatan suara dapat diatur.</li>
            <li><strong>Ukuran Teks</strong> &mdash; memperbesar atau memperkecil tulisan (80% sampai 150%).</li>
            <li><strong>Kontras</strong> &mdash; kontras gelap, kontras terang, atau warna terbalik.</li>
            <li><strong>Warna</strong> &mdash; saturasi rendah, saturasi tinggi, atau abu-abu (untuk buta warna).</li>
            <li><strong>Font Mudah Dibaca</strong>, <strong>Jarak Huruf</strong>, <strong>Tinggi Baris</strong>, dan
                <strong>Teks Rata Kiri</strong> &mdash; membantu pembaca dengan disleksia atau low vision.</li>
            <li><strong>Sorot Tautan</strong> dan <strong>Sorot Judul</strong> &mdash; menandai tautan, tombol, dan
                judul agar mudah ditemukan.</li>
            <li><strong>Kursor Besar</strong> dan <strong>Panduan Baca</strong> &mdash; kursor yang lebih besar dan
                garis bantu yang mengikuti kursor saat membaca.</li>
            <li><strong>Sembunyikan Gambar</strong> dan <strong>Hentikan Animasi</strong> &mdash; mengurangi gangguan
                visual dan gerakan.</li>
            <li><strong>Atur Ulang Semua</strong> &mdash; mengembalikan tampilan ke pengaturan awal.</li>
        </ul>
        <p>Pengaturan yang Anda pilih akan diingat oleh browser Anda pada kunjungan berikutnya.</p>

        <h2>Navigasi dengan Keyboard dan Pembaca Layar</h2>
        <ul>
            <li>Tekan <kbd>Tab</kbd> saat halaman pertama dibuka untuk
                memunculkan tautan <em>Lewati ke konten utama</em>.</li>
            <li>Semua menu dapat dibuka dengan <kbd>Enter</kbd> dan
                ditutup dengan <kbd>Esc</kbd>.</li>
            <li>Website ini dapat digunakan bersama pembaca layar seperti NVDA, JAWS, TalkBack, dan VoiceOver.</li>
        </ul>

        <h2>Keterbatasan</h2>
        <p>
            Kami terus berupaya menyempurnakan website ini. Sebagian dokumen lama (misalnya berkas PDF hasil
            pindaian) dan konten dari pihak ketiga (seperti peta dan video tertanam) mungkin belum sepenuhnya
            aksesibel. Bila Anda membutuhkan dokumen dalam format lain, silakan hubungi kami.
        </p>

        <h2>Umpan Balik</h2>
        <p>
            Jika Anda mengalami kesulitan mengakses informasi di website ini, sampaikan kepada kami melalui kontak
            berikut. Kami akan berusaha menanggapi dan memberikan informasi dalam format yang sesuai.
        </p>
        <ul class="aks-kontak">
            <li><strong>Email:</strong> <span data-kontak="email">-</span></li>
            <li><strong>Telepon:</strong> <span data-kontak="phone">-</span></li>
            <li><strong>Alamat:</strong> <span data-kontak="address">-</span></li>
        </ul>

        <p class="aks-catatan">Pernyataan ini terakhir diperbarui pada 23 November 2026.</p>
    </section>
@endsection

@section('morejs')
    <script>
        // Isi kontak umpan balik dari profil kontak
        fetch('{{ route('contact.profile.json') }}')
            .then((response) => response.json())
            .then((data) => {
                document.querySelectorAll('[data-kontak]').forEach((el) => {
                    el.innerHTML = data?.[el.dataset.kontak] || '-';
                });
            })
            .catch(() => {});
    </script>
@endsection
