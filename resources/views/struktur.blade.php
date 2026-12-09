@extends('base')

@section('css')
    <style>
        .st-wadah {
            width: 80%;
            margin: 0 auto;
        }

        /* Shimmer selama data & gambar struktur dimuat */
        .st-sk {
            aspect-ratio: 16 / 10;
            width: 100%;
            border-radius: 12px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 18px;
            background: linear-gradient(90deg, #eef1f5 25%, #f8fafc 50%, #eef1f5 75%);
            background-size: 200% 100%;
            animation: st-kilau 1.2s ease-in-out infinite;
        }

        .st-sk span {
            font-size: 14px;
            color: #6b7280;
        }

        @keyframes st-kilau {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .st-img {
            display: block;
            width: 100%;
            height: auto;
            opacity: 0;
            transition: opacity .4s ease;
        }

        .st-wadah:not(.siap) #aImage {
            display: block;
            height: 0;
            overflow: hidden;
        }

        .st-wadah.siap .st-sk {
            display: none;
        }

        .st-wadah.siap .st-img {
            opacity: 1;
        }

        .st-kosong {
            text-align: center;
            color: #6b7280;
            padding: 40px 0;
            margin: 0;
        }

        @media (max-width: 640px) {
            .st-wadah {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .st-sk {
                animation: none;
            }

            .st-img {
                transition: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="background-overlay">
            <div class="overlay-text">
                <a class="font-bold text-white  text-4xl">STRUKTUR ORGANISASI </a> <a
                    class="font-bold text-4xl text-white">BPKAD</a> <br>
                <a class="font-bold text-white">Profil bpkad surakarta</a>
            </div>
        </div>
        <img class="background-image" src="{{ asset('assets/local/struktur.png') }}" alt=""
            style="object-position: top" />
    </div>




    <section class="visi-misi-section">
        <img class="background" src="{{ asset('assets/local/ornament2.png') }}" alt="" />

        <div class="container">
            <div class="visi-misi-wrapper">

                <!-- Kiri: Kartu Visi & Misi -->
                <div class="visi-misi-cards">

                    <!-- Card Visi -->
                    <div class="card-visimisi first">
                        <div class="card-header">Struktur Organisasi</div>
                        <div class="card-body">
                            <div class="st-wadah" id="stWadah" aria-busy="true">
                                <div class="st-sk" aria-hidden="true">
                                    <span>Memuat bagan struktur organisasi...</span>
                                </div>
                                <p class="st-kosong" hidden>Bagan struktur organisasi belum tersedia.</p>
                                <a id="aImage" target="_blank" rel="noopener" title="Buka gambar ukuran penuh">
                                    <img id="srcImg" class="st-img"
                                        alt="Bagan Struktur Organisasi BPKAD Kota Surakarta" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
@endsection

@section('morejs')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            short_image()
        });

        function short_image() {
            const wadah = document.getElementById('stWadah');
            const link = document.getElementById('aImage');
            const img = document.getElementById('srcImg');

            const siap = () => {
                wadah.classList.add('siap');
                wadah.setAttribute('aria-busy', 'false');
            };
            const kosong = () => {
                siap();
                link.hidden = true;
                wadah.querySelector('.st-kosong').hidden = false;
            };

            // Gambar selesai dimuat (atau diganti gambar "Tidak ada gambar" bila 404) -> sembunyikan shimmer
            img.addEventListener('load', siap);

            fetch('{{ route('profile.json') }}')
                .then((response) => response.json())
                .then((data) => {
                    if (!data?.structure) return kosong();
                    let href = '{{ asset('dataimage') }}';
                    href = href.replace('/dataimage', data.structure);
                    link.setAttribute('href', href);
                    img.setAttribute('src', href);
                })
                .catch(kosong);
        }
    </script>
@endsection
