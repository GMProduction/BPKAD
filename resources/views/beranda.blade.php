@extends('base')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/import/slick-1.8.1/slick/slick.css') }} " />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/import/slick-1.8.1/slick/slick-theme.css') }} " />

    <style>
        #slider {
            opacity: 1;
            transition: opacity 1s;
        }

        #slider.fadeOut {
            opacity: 0;
        }

        .isDisabled {
            color: white;
            cursor: not-allowed;
            opacity: 0.5;
            text-decoration: none;
        }
    </style>

    <style>
        /* ---------- Kotak kontak di bawah slider ---------- */
        .ki-wrap {
            position: relative;
            width: 90%;
            max-width: 1400px;
            margin: -70px auto 0;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, .10);
            z-index: 2;
        }

        .ki-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .ki-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 24px 24px;
            min-width: 0;
        }

        .ki-item+.ki-item {
            border-left: 1px solid #e5e7eb;
        }

        .ki-ikon {
            flex: none;
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .ki-teks {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .ki-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #ff4400;
        }

        .ki-isi {
            margin: 0;
            font-size: 14px;
            line-height: 1.55;
            color: #1f2937;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        a.ki-isi {
            text-decoration: none;
        }

        a.ki-isi:hover {
            color: #ff4400;
            text-decoration: underline;
        }

        /* ---------- Video Terbaru: tepi atas & bawah latar dibuat memudar ---------- */
        .video-section2 {
            position: relative;
            isolation: isolate;
            background-size: cover;
            background-position: center;
        }

        .video-section2::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: linear-gradient(to bottom,
                    #fff 0,
                    rgba(255, 255, 255, .85) 60px,
                    rgba(255, 255, 255, 0) 200px,
                    rgba(255, 255, 255, 0) calc(100% - 200px),
                    rgba(255, 255, 255, .85) calc(100% - 60px),
                    #fff 100%);
        }

        .video-section2>.video-overlay {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 600px) {
            .video-section2::before {
                background: linear-gradient(to bottom,
                        #fff 0,
                        rgba(255, 255, 255, 0) 110px,
                        rgba(255, 255, 255, 0) calc(100% - 110px),
                        #fff 100%);
            }
        }

        /* ---------- Aspirasi: gambar latar menutup penuh section (tanpa celah putih di atas footer) ---------- */
        .aspirasi-section {
            position: relative;
            overflow: hidden;
        }

        .aspirasi-section>.bg-aspirasi {
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ---------- Aplikasi Online ---------- */
        .ao-section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 72px 24px;
        }

        .ao-head {
            text-align: center;
            margin-bottom: 40px;
        }

        .ao-head h2 {
            margin: 0 0 10px;
        }

        .ao-head p {
            margin: 0 auto;
            max-width: 560px;
            color: #5b6472;
        }

        .ao-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        .ao-kartu {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 22px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .06);
            color: #1f2937 !important;
            text-decoration: none !important;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .ao-kartu:hover,
        .ao-kartu:focus-visible {
            transform: translateY(-4px);
            border-color: #ff4400;
            box-shadow: 0 14px 30px rgba(255, 68, 0, .12);
        }

        .ao-atas {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ao-logo {
            position: relative;
            flex: none;
            width: 56px;
            height: 56px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(135deg, #fff1ea, #ffe0d1);
            border: 1px solid #f3e1d8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ao-logo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 3px;
            background: #fff;
        }

        .ao-inisial {
            font-weight: 700;
            font-size: 18px;
            color: #ff4400;
            letter-spacing: .04em;
        }

        .ao-nama {
            min-width: 0;
        }

        .ao-nama h3 {
            margin: 0 0 2px;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0b3a6e;
            letter-spacing: .02em;
        }

        .ao-nama p {
            margin: 0;
            font-size: 13px;
            line-height: 1.45;
            color: #5b6472;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
        }

        .ao-desk {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: #374151;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
        }

        .ao-kaki {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #eef0f3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
        }

        .ao-host {
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }

        .ao-buka {
            flex: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #ff4400;
        }

        .ao-buka svg {
            width: 16px;
            height: 16px;
            transition: transform .25s ease;
        }

        .ao-kartu:hover .ao-buka svg,
        .ao-kartu:focus-visible .ao-buka svg {
            transform: translate(2px, -2px);
        }

        .ao-kosong {
            text-align: center;
            color: #6b7280;
        }

        @media (prefers-reduced-motion: reduce) {

            .ao-kartu,
            .ao-buka svg {
                transition: none;
            }
        }

        @media (max-width: 1100px) {
            .ao-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .ao-section {
                padding: 48px 16px;
            }

            .ao-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        /* Shimmer saat data kontak dimuat */
        .ki-sk {
            display: block;
            width: 190px;
            max-width: 100%;
            height: 12px;
            margin: 5px 0 3px;
            border-radius: 6px;
            background: linear-gradient(90deg, #eef1f5 25%, #f8fafc 50%, #eef1f5 75%);
            background-size: 200% 100%;
            animation: ki-kilau 1.2s ease-in-out infinite;
        }

        .ki-sk.pendek {
            width: 120px;
        }

        @keyframes ki-kilau {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ki-sk {
                animation: none;
            }
        }

        @media (max-width: 1100px) {
            .ki-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ki-item:nth-child(3) {
                border-left: 0;
            }

            .ki-item:nth-child(n+3) {
                border-top: 1px solid #e5e7eb;
            }
        }

        @media (max-width: 600px) {
            .ki-wrap {
                width: calc(100% - 32px);
            }

            .ki-grid {
                grid-template-columns: 1fr;
            }

            .ki-item {
                padding: 16px 18px;
            }

            .ki-item+.ki-item {
                border-left: 0;
                border-top: 1px solid #e5e7eb;
            }
        }
    </style>
@endsection

@section('content')
    <div class="slider-items">
        <div class="background-layer">
            <div class="slider-header">
                @foreach ($slider as $slide)
                    <img src="{{ asset($slide->image) }}" alt="Banner BPKAD Kota Surakarta {{ $loop->iteration }}" />
                @endforeach
            </div>
        </div>
    </div>

    <img class="absolute z-[-2]" src="{{ asset('assets/local/ornament1.jpg') }}" alt="" />

    <section class="ki-wrap" aria-label="Kontak BPKAD" aria-busy="true" data-aos="fade-up">
        <div class="ki-grid">
            <div class="ki-item">
                <img class="ki-ikon" src="{{ asset('assets/local/mail.png') }}" alt="" width="40" height="40" />
                <div class="ki-teks">
                    <span class="ki-label">Email</span>
                    <a class="ki-isi textEmailH" href="#"><span class="ki-sk" aria-hidden="true"></span></a>
                </div>
            </div>
            <div class="ki-item">
                <img class="ki-ikon" src="{{ asset('assets/local/location-pin.png') }}" alt="" width="40" height="40" />
                <div class="ki-teks">
                    <span class="ki-label">Alamat</span>
                    <p class="ki-isi textAddressH"><span class="ki-sk" aria-hidden="true"></span><span class="ki-sk pendek" aria-hidden="true"></span></p>
                </div>
            </div>
            <div class="ki-item">
                <img class="ki-ikon" src="{{ asset('assets/local/phone.png') }}" alt="" width="40" height="40" />
                <div class="ki-teks">
                    <span class="ki-label">Telepon</span>
                    <a class="ki-isi textPhoneH" href="#"><span class="ki-sk" aria-hidden="true"></span></a>
                </div>
            </div>
            <div class="ki-item">
                <img class="ki-ikon" src="{{ asset('assets/local/schedule.png') }}" alt="" width="40" height="40" />
                <div class="ki-teks">
                    <span class="ki-label">Jam Layanan</span>
                    <p class="ki-isi textOfficeHoursH"><span class="ki-sk" aria-hidden="true"></span><span class="ki-sk pendek" aria-hidden="true"></span></p>
                </div>
            </div>
        </div>
    </section>


    <div class=" flex justify-center mt-16 mb-16">

        <p class="t-primary font-bold text-5xl  mb-3 " data-aos="fade-up">Berita Terkini</p>
    </div>

    <section class="py-12 px-4 sm:px-10 bg-white">
        <div class="kb-wrap">
            @if ($firstarticle)
                @include('partials.berita.utama', ['article' => $firstarticle])
            @endif

            <h3 class="kb-subjudul">Berita Lainnya</h3>
            <div class="kb-grid">
                @foreach ($articles as $article)
                    @include('partials.berita.kartu', ['article' => $article])
                @endforeach
            </div>

            <div class="kb-aksi">
                <a href="{{ url('/artikel') }}" class="kb-tombol-garis">Lihat Semua Berita <span
                        aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>


    <section class="video-section2" style="background-image: url('{{ asset('assets/local/kota.png') }}');">
        <div class="video-overlay">

            <div class="video-header">
                <h2>Video Terbaru</h2>
                <p>BPKAD Kota Surakarta menghadirkan video terbaru yang membahas berbagai hal menarik seputar
                    pengelolaan keuangan daerah, inovasi pelayanan, serta perkembangan terbaru dalam tata kelola
                    pemerintahan yang transparan dan akuntabel</p>
            </div>

            @if ($youtube && count($youtube) > 0)
                <div class="video-embeds">
                    @foreach ($youtube as $yt)
                        <div class="video-frame sk-wadah" style="--sk-tinggi: 0px" data-sk-label="Memuat video...">
                            <iframe src="{{ $yt->url }}" title="Video YouTube BPKAD Surakarta {{ $loop->iteration }}" allowfullscreen></iframe>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>





    <section class="ao-section" aria-labelledby="ao-judul">
        <div class="ao-head" data-aos="fade-up">
            <h2 id="ao-judul" class="t-primary font-bold text-5xl">Aplikasi Online</h2>
            <p>Layanan digital BPKAD Kota Surakarta yang dapat diakses langsung secara daring.</p>
        </div>

        @if (count($application))
            <div class="ao-grid">
                @foreach ($application as $ap)
                    @php
                        $host = parse_url((string) $ap->url, PHP_URL_HOST) ?: $ap->url;
                        $host = preg_replace('/^www\./', '', (string) $host);
                        // Inisial cadangan jika logo gagal dimuat: 'HIBAH ONLINE' -> HO, 'SINTA' -> SN, 'SIPERON' -> SP
                        $kata = preg_split('/\s+/', trim(preg_replace('/[^A-Za-z0-9 ]/', ' ', strtoupper((string) $ap->name))));
                        if (count($kata) >= 2) {
                            $inisial = substr($kata[0], 0, 1) . substr($kata[1], 0, 1);
                        } elseif (str_starts_with($kata[0], 'SI') && strlen($kata[0]) > 3) {
                            $inisial = 'S' . substr($kata[0], 2, 1);
                        } else {
                            $inisial = substr($kata[0], 0, 2);
                        }
                    @endphp
                    <a href="{{ $ap->url }}" target="_blank" rel="noopener" class="ao-kartu" data-aos="fade-up"
                        aria-label="{{ $ap->name }}: {{ $ap->short_description }} (membuka tab baru)">
                        <div class="ao-atas">
                            <div class="ao-logo" aria-hidden="true">
                                <span class="ao-inisial">{{ $inisial }}</span>
                                @if (!empty($ap->image))
                                    <img src="{{ asset($ap->image) }}" alt="" data-no-fallback
                                        onerror="this.remove()">
                                @endif
                            </div>
                            <div class="ao-nama">
                                <h3>{{ $ap->name }}</h3>
                                @if ($ap->short_description)
                                    <p>{{ $ap->short_description }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($ap->description)
                            <p class="ao-desk">{{ $ap->description }}</p>
                        @endif
                        <div class="ao-kaki">
                            <span class="ao-host">{{ $host }}</span>
                            <span class="ao-buka" aria-hidden="true">Buka
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17 17 7M8 7h9v9" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="ao-kosong">Belum ada aplikasi online.</p>
        @endif
    </section>


    <div class="aspirasi-section">
        <img src="{{ asset('assets/local/aduan.jpg') }}" alt="" class="bg-aspirasi">

        <div class="aspirasi-left" data-aos="fade-up">
            <img class="background" src="{{ asset('assets/local/bg-aspirasi.png') }}" alt="" />
            <div class="card">
                <img src="{{ asset('assets/local/ulas.png') }}" class="w-logo" alt="Logo ULAS Surakarta" />
                <h3>Kirim Aspirasi Anda</h3>
                <p>Yuk, Masukan aspirasimu untuk BPKAD yang lebih baik</p>
                <a href="https://ulas.surakarta.go.id/" target="_blank">Kirim Aspirasi</a>
            </div>
            <div class="card second">
                <img src="{{ asset('assets/local/span.png') }}" class="w-logo" alt="Logo SP4N LAPOR" />
                <h3>Kirim Laporan<br>Pengaduan Online</h3>
                <p>Sampaikan Laporan langsung kepada instansi pemerintah berwenang</p>
                <a href="https://www.lapor.go.id/" target="_blank">SP4N LAPOR</a>
            </div>
            <div class="card">
                <img src="{{ asset('assets/local/laporwali.png') }}" class="w-logo" alt="Logo Lapor Mas Wali" />
                <h3>Lapor Mas Wali</h3>
                <p>Aduan kini lebih mudah! Lapor langsung ke Mas Wali lewat WhatsAp</p>
                <a href="https://wa.me/6281225067171" target="_blank">Lapor Mas Wali</a>
            </div>
        </div>
        <div class="aspirasi-right" data-aos="fade-left">
        </div>
    </div>
@endsection
@section('morejs')
    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

    <script type="text/javascript" src="{{ asset('assets/import/slick-1.8.1/slick/slick.min.js') }} "></script>

    <script>
        $('.slider-header').slick({
            autoplay: true,
            autoplayspeed: 500,
            fade: true,

        });

        $('.slider-aplikasi').slick({
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 3,
            responsive: [{
                    breakpoint: 1500,
                    settings: {
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 760,
                    settings: {
                        centerMode: true,
                        centerPadding: '20px',
                        slidesToShow: 1
                    }
                }
            ]
        });

        function videoSlick() {
            if ($('.video-slide').hasClass('slick-initialized')) {
                $('.video-slide').slick('destroy');
            }
            $('.video-slide').slick({
                centerMode: true,
                centerPadding: '40px',
                slidesToShow: 2,
                responsive: [{
                        breakpoint: 1200,
                        settings: {
                            centerMode: false,
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 760,
                        settings: {
                            centerMode: false,
                            slidesToShow: 1
                        }
                    }
                ]
            });
        }

        var imgArray = [];
        var curIndex = 0;
        var imgDuration = 1000;


        $(document).ready(function() {
            getYoutubeVideo()
            contact()
        })

        function getYoutubeVideo() {
            fetch('{{ route('youtube.video.json') }}')
                .then((response) => response.json())
                .then(data => {
                    $('#ytVideo').empty();
                    $.each(data, function(k, v) {
                        $('#ytVideo').append(v.url)
                    })
                    videoSlick()
                })
        }

        function contact() {
            fetch('{{ route('contact.profile.json') }}')
                .then((response) => response.json())
                .then((data) => {
                    document.querySelector('.ki-wrap')?.setAttribute('aria-busy', 'false');
                    const email = document.querySelector('.textEmailH');
                    const phone = document.querySelector('.textPhoneH');
                    if (email) {
                        email.textContent = data?.email || '-';
                        if (data?.email) email.href = 'mailto:' + String(data.email).trim();
                    }
                    if (phone) {
                        phone.textContent = data?.phone || '-';
                        if (data?.phone) phone.href = 'tel:' + String(data.phone).replace(/[^0-9+]/g, '');
                    }
                    const address = document.querySelector('.textAddressH');
                    if (address) address.innerHTML = data?.address || '-';
                    const hours = document.querySelector('.textOfficeHoursH');
                    if (hours) hours.innerHTML = data?.office_hours || '-';
                })
                .catch(() => {
                    // Gagal memuat: hentikan shimmer, tampilkan tanda strip
                    document.querySelector('.ki-wrap')?.setAttribute('aria-busy', 'false');
                    document.querySelectorAll('.ki-isi').forEach((el) => {
                        if (el.querySelector('.ki-sk')) el.textContent = '-';
                    });
                })
        }
    </script>
@endsection
