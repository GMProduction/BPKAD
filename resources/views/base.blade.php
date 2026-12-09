<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>BPKAD || Badan Pengelolaan Keuangan dan Aset Daerah Surakarta </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="{{ asset('css/appstyle/genosstailwind.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/import/aos-master/dist/aos.css') }}" type="text/css">

    {{-- <link rel="stylesheet"



    {{-- ICON --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="{{ asset('/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/berita.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/footer.css') }}" rel="stylesheet">
    <link href="{{ asset('/css/tabel.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" />

    <!-- Bootstrap JS (harus sebelum Summernote) -->
    <script src="//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>


    {{-- Gambar pengganti "Tidak ada gambar" untuk semua gambar yang gagal dimuat (404).
         Tambahkan atribut data-no-fallback pada <img> yang tidak ingin diganti. --}}
    <script>
        (function() {
            var fallback = @json(asset('assets/local/no-image.svg'));

            function useFallback(img) {
                if (!img || img.tagName !== 'IMG' || img.hasAttribute('data-no-fallback')) return;
                if (img.dataset.fallbackApplied) return;
                img.dataset.fallbackApplied = '1';
                img.onerror = null;
                img.src = fallback;
                img.classList.add('img-fallback');
            }

            // Tangkap error gambar di seluruh halaman (event error tidak "bubble", jadi pakai capture)
            document.addEventListener('error', function(e) {
                useFallback(e.target);
            }, true);

            // Gambar yang sudah gagal sebelum script ini berjalan, atau src kosong
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('img').forEach(function(img) {
                    var src = img.getAttribute('src');
                    if ((img.complete && img.naturalWidth === 0 && src) || src === '') useFallback(img);
                });
            });
        })();
    </script>
    <style>
        img.img-fallback {
            object-fit: cover;
            background: #eef1f5;
        }
    </style>

    {{-- Shimmer global saat memuat: semua <img> + pembungkus .sk-wadah (lihat public/css/shimmer.css) --}}
    <link href="{{ asset('/css/shimmer.css') }}" rel="stylesheet">
    <script>
        (function() {
            function wadahDari(el) {
                return el && el.closest ? el.closest('.sk-wadah') : null;
            }

            function wadahSiap(wadah) {
                if (!wadah || wadah.classList.contains('siap')) return;
                wadah.classList.add('siap');
                wadah.setAttribute('aria-busy', 'false');
            }

            function selesai(el) {
                if (!el || (el.tagName !== 'IMG' && el.tagName !== 'IFRAME')) return;
                el.classList.remove('sk-memuat');
                // Gambar yang sedang diganti "Tidak ada gambar" tetap dianggap selesai saat gambar pengganti termuat
                if (el.tagName === 'IFRAME' && !el.getAttribute('src')) return;
                wadahSiap(wadahDari(el));
            }

            function tandaiGambar(img) {
                if (!img || img.tagName !== 'IMG') return;
                if (img.getAttribute('src') && !img.complete) img.classList.add('sk-memuat');
                else if (img.complete && img.naturalWidth > 0) selesai(img);
            }

            function siapkanWadah(wadah) {
                if (wadah.dataset.skSiapkan) return;
                wadah.dataset.skSiapkan = '1';
                wadah.setAttribute('aria-busy', 'true');
                if (!wadah.querySelector(':scope > .sk-lapis')) {
                    var lapis = document.createElement('div');
                    lapis.className = 'sk-lapis';
                    lapis.setAttribute('aria-hidden', 'true');
                    lapis.textContent = wadah.getAttribute('data-sk-label') || 'Memuat...';
                    wadah.insertBefore(lapis, wadah.firstChild);
                }
            }

            // Tampilkan pesan bila isi wadah memang tidak tersedia (dipanggil dari halaman)
            window.shimmerKosong = function(wadah, pesan) {
                if (!wadah) return;
                wadah.querySelectorAll('img, iframe').forEach(function(m) {
                    m.hidden = true;
                });
                var p = document.createElement('p');
                p.className = 'sk-kosong';
                p.textContent = pesan || 'Konten belum tersedia.';
                wadah.appendChild(p);
                wadahSiap(wadah);
            };

            // load & error tidak "bubble", jadi ditangkap lewat capture di document
            document.addEventListener('load', function(e) {
                selesai(e.target);
            }, true);
            document.addEventListener('error', function(e) {
                if (e.target && e.target.tagName === 'IMG') e.target.classList.remove('sk-memuat');
                if (e.target && e.target.tagName === 'IMG' && e.target.hasAttribute('data-no-fallback')) selesai(e
                    .target);
            }, true);

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.sk-wadah').forEach(function(w) {
                    siapkanWadah(w);
                    // Wadah tanpa gambar/iframe sama sekali: jangan berkilau terus
                    if (!w.querySelector('img, iframe')) wadahSiap(w);
                });
                document.querySelectorAll('img').forEach(tandaiGambar);
                // Wadah gambar yang sudah termuat dari cache
                document.querySelectorAll('.sk-wadah img').forEach(function(img) {
                    if (img.complete && img.naturalWidth > 0) selesai(img);
                });

                // Gambar yang ditambahkan / diganti src-nya belakangan (mis. "Muat Lebih Banyak", fetch)
                if (window.MutationObserver) {
                    new MutationObserver(function(records) {
                        records.forEach(function(r) {
                            if (r.type === 'attributes') {
                                tandaiGambar(r.target);
                                return;
                            }
                            r.addedNodes.forEach(function(n) {
                                if (n.nodeType !== 1) return;
                                if (n.tagName === 'IMG') tandaiGambar(n);
                                else if (n.querySelectorAll) n.querySelectorAll('img').forEach(tandaiGambar);
                            });
                        });
                    }).observe(document.body, {
                        childList: true,
                        subtree: true,
                        attributes: true,
                        attributeFilter: ['src']
                    });
                }
            });
        })();
    </script>

    {{-- Semua tautan ke situs lain dibuka di tab baru (termasuk tautan di konten dari database) --}}
    <script>
        (function() {
            var TEKS_TAB_BARU = ' (membuka tab baru)';

            function eksternal(a) {
                var href = a.getAttribute('href');
                if (!href || !/^(https?:)?\/\//i.test(href.trim())) return false;
                try {
                    return new URL(href, location.href).hostname !== location.hostname;
                } catch (e) {
                    return false;
                }
            }

            function proses(a) {
                if (!a || a.tagName !== 'A' || a.dataset.eksternal || !eksternal(a)) return;
                a.dataset.eksternal = '1';
                a.setAttribute('target', '_blank');
                var rel = (a.getAttribute('rel') || '').split(/\s+/).filter(Boolean);
                if (rel.indexOf('noopener') === -1) rel.push('noopener');
                a.setAttribute('rel', rel.join(' '));

                // Beri tahu pengguna pembaca layar bahwa tautan membuka tab baru
                var label = a.getAttribute('aria-label');
                if (label) {
                    if (!/tab baru/i.test(label)) a.setAttribute('aria-label', label + TEKS_TAB_BARU);
                } else if (!/tab baru/i.test(a.textContent || '')) {
                    var sr = document.createElement('span');
                    sr.className = 'sr-only';
                    sr.textContent = TEKS_TAB_BARU;
                    a.appendChild(sr);
                }
            }

            function prosesDi(root) {
                if (root.tagName === 'A') proses(root);
                if (root.querySelectorAll) root.querySelectorAll('a[href]').forEach(proses);
            }

            document.addEventListener('DOMContentLoaded', function() {
                prosesDi(document.body);
                if (window.MutationObserver) {
                    new MutationObserver(function(records) {
                        records.forEach(function(r) {
                            if (r.type === 'attributes') {
                                delete r.target.dataset.eksternal;
                                proses(r.target);
                                return;
                            }
                            r.addedNodes.forEach(function(n) {
                                if (n.nodeType === 1) prosesDi(n);
                            });
                        });
                    }).observe(document.body, {
                        childList: true,
                        subtree: true,
                        attributes: true,
                        attributeFilter: ['href']
                    });
                }
            });
        })();
    </script>

    @yield('css')
</head>

<body class="font-poppins" style="position: relative">
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>
    <style>
        .skip-link {
            position: absolute;
            left: 8px;
            top: -100px;
            z-index: 9999;
            padding: 12px 18px;
            background: #0b4a8b;
            color: #fff;
            font-weight: 700;
            border-radius: 0 0 8px 8px;
            text-decoration: none;
        }

        .skip-link:focus {
            top: 0;
            outline: 3px solid #ffbf00;
        }

        /* Menu desktop: buka juga saat difokus keyboard, tutup saat Esc */
        .nav-desktop li.group:focus-within>ul {
            display: block;
        }

        .nav-desktop li.group.menu-tutup>ul {
            display: none !important;
        }

        #konten-utama:focus {
            outline: none;
        }

        a:focus-visible,
        button:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid #ffbf00 !important;
            outline-offset: 2px;
        }

        iframe {
            width: 100%;
        }

        @media (min-width: 768px) {
            iframe {
                height: 300px;
                width: 500px;
            }
        }
    </style>
    <div class="nav-top">
        <a href="/" class=" z-10 logo-container" aria-label="Beranda BPKAD Kota Surakarta">
            <img src="{{ asset('/assets/local/logosurakarta.png') }}" class="logo  " alt="Surakarta Logo">
            <img src="{{ asset('/assets/local/logobpkad.png') }}" class="logo  " alt="BPKAD Logo">
            <img src="{{ asset('/assets/local/berakhlak.png') }}" class="logo  " alt="Berakhlak Logo">
            <img src="{{ asset('/assets/local/bangga.png') }}" class="logo  " alt="Bangga Melayani Bangsa Logo">
        </a>
        <a class="z-10 text">BPKAD KOTA SURAKARTA</a>
        <img src="{{ asset('assets/local/navtop.png') }}" class="img" alt="" aria-hidden="true" />
    </div>

    <nav aria-label="Menu utama" class="bg-transparent  sticky top-0 z-1 transition duration-300 z-10 shadow-sm " style="background: white">

        <div class="nav-view  nav-mobile">
            <p>BPKAD KOTA SURAKARTA</p>
            <button type="button" class="toggle-menu" aria-controls="mobile-menu" aria-expanded="false">
                <span class="sr-only">Buka menu utama</span>
                <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>

        <div class="mobile-menu" id="mobile-menu">
            <ul
                class="md:bg-transparent flex flex-col text-md p-4 bg-gray-50   border border-gray-100 md:flex-row md:space-x-8 md:mt-0 sm-text md:font-medium md:border-0    ">
                <li>
                    <a href="/"
                        class="menu flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto {{ request()->is('/') ? 'active' : '' }}">
                        Beranda
                    </a>

                </li>

                <li>
                    <button type="button"
                        class="menu dropdown-toggle flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium transition duration-300 md:text-zinc-200 rounded hover:bg-gray-400 md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto {{ request()->is('profil*') ? 'active' : '' }}">
                        Profil

                    </button>

                    <ul class="menu hidden py-1 text-md text-gray-700 absolute rounded-md bg-white duration-300 z-10">
                        <li><a href="/profil/sejarah" class="block py-2 px-4 hover:bg-gray-100">Sejarah</a></li>
                        <li><a href="/profil/visimisi" class="block py-2 px-4 hover:bg-gray-100">Visi & Misi</a></li>
                        <li><a href="/profil/struktur" class="block py-2 px-4 hover:bg-gray-100">Struktur Organisasi</a>
                        </li>
                        <li><a href="/profil/motto" class="block py-2 px-4 hover:bg-gray-100">Motto</a></li>
                        <li><a href="/profil/sk-pengelola-website" class="block py-2 px-4 hover:bg-gray-100">SK
                                Pengelola Website</a></li>
                    </ul>
                </li>


                <li class="group">
                    <button
                        class=" menu dropdown-toggle  flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto    {{ request()->is('layanan*') ? 'active' : '' }}    ">Layanan

                    </button>


                    <ul class="menu hidden py-1 text-md text-gray-700 absolute rounded-md bg-white duration-300 z-10">


                        <li>
                            <a href="{{ route('maklumat') }}" class="block py-2 px-4 hover:bg-gray-100  ">Maklumat
                                Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ route('sp') }}" class="block py-2 px-4 hover:bg-gray-100  ">Standar
                                Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ route('skm') }}" class="block py-2 px-4 hover:bg-gray-100  ">Survey
                                Kepuasan
                                Masyarakat</a>
                        </li>

                        <li>
                            <a href="https://sippn.menpan.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">
                                SIPPN</a>
                        </li>

                        <li>
                            <a href="{{ route('informasilayanan') }}" class="block py-2 px-4 hover:bg-gray-100  ">
                                Informasi Layanan</a>
                        </li>
                    </ul>

                </li>


                <li class="group">
                    <button
                        class=" menu flex dropdown-toggle  justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto    {{ request()->is('aduan*') ? 'active' : '' }}   ">Aduan

                    </button>


                    <ul class="menu hidden py-1 text-md text-gray-700 absolute rounded-md bg-white duration-300 z-10">


                        <li>
                            <a href="https://www.lapor.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">SP4N</a>
                        </li>
                        <li>
                            <a href="https://ulas.surakarta.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">ULAS</a>
                        </li>
                        <li>
                            <a href="https://wa.me/6281225067171" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">Lapor Mas Wali</a>
                        </li>
                        <li>
                            <a href="{{ route('skaduan') }}" class="block py-2 px-4 hover:bg-gray-100  ">SK
                                Pengelola
                                Aduan</a>
                        </li>

                        <li>
                            <a href="{{ route('grafikaduan') }}" class="block py-2 px-4 hover:bg-gray-100  ">
                                Grafik Aduan</a>
                        </li>
                    </ul>

                </li>


                <li class="group">
                    <button
                        class=" menu flex dropdown-toggle  justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto   {{ request()->is('bidang*') ? 'active' : '' }}  ">Bidang
                    </button>



                    <!-- Dropdown bidang -->

                    <ul class="menu hidden py-1 text-md text-gray-700 absolute rounded-md bg-white duration-300 z-10">
                        <li>
                            <a href="{{ route('sekretariat') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Sekretariat</a>
                        </li>
                        <li>
                            <a href="{{ route('anggaran') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Anggaran</a>
                        </li>
                        <li>
                            <a href="{{ route('perbendaharaan') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Perbendaharaan dan Akuntansi</a>
                        </li>
                        <li>
                            <a href="{{ route('aset') }}" class="block py-2 px-4 hover:bg-gray-100  ">Aset</a>
                        </li>
                        <li>
                            <a href="{{ route('uptd') }}" class="block py-2 px-4 hover:bg-gray-100  ">UPTD</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="/artikel"
                        class=" menu flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto  {{ request()->is('artikel*') ? 'active' : '' }}  ">Artikel</a>
                </li>

                <li class="group">
                    <button type="button"
                        class="nav-button dropdown-toggle  menu flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto   {{ request()->is('ppid*') ? 'active' : '' }}   ">PPID
                    </button>
                    <!-- Dropdown menu -->

                    <ul
                        class="py-1 text-md text-gray-700 absolute hidden  rounded-md group-hover:block bg-white  duration-300 z-10">
                        <li>
                            <a href="/ppid/informasi-berkala" class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Berkala</a>
                        </li>
                        <li>
                            <a href="{{ route('information.serta-merta') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Serta
                                Merta</a>
                        </li>
                        <li>
                            <a href="{{ route('information.setiap-saat') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Setiap
                                saat</a>
                        </li>
                        <li>
                            <a href="{{ route('information.di-kecualikan') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Dikecualikan</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('information.public') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Daftar Informasi Publik</a>
                        </li> --}}
                        <li>
                            <a target="_blank" rel="noopener" href="https://simonik.surakarta.go.id/"
                                class="block py-2 px-4 hover:bg-gray-100  ">Permohonan Informasi</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('information.dasarhukumppid') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Dasar Hukum PPID</a>
                        </li> --}}
                        <li>
                            <a href="https://moniks.surakarta.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">SIMONIKS</a>
                        </li>
                    </ul>
                </li>

                <li class="group">
                    <button type="button"
                        class=" menu dropdown-toggle  flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto  {{ request()->is('produk-hukum*') ? 'active' : '' }}  ">Produk
                        Hukum
                    </button>
                        <!-- Dropdown menu -->

                        <ul
                            class="py-1 text-md text-gray-700 absolute hidden  rounded-md group-hover:block bg-white  duration-300 z-10">
                            <li>
                                <a href="{{ route('produkhukumperda') }}"
                                    class="block py-2 px-4 hover:bg-gray-100  ">Produk Hukum
                                    Perda</a>
                            </li>
                            <li>
                                <a href="{{ route('produkhukumperwali') }}"
                                    class="block py-2 px-4 hover:bg-gray-100 ">Produk
                                    Hukum Perwali</a>
                            </li>
                        </ul>
                </li>

                <li>
                    <a href="{{ route('faq') }}"
                        class=" menu flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium  transition duration-300 d:text-zinc-200  rounded hover:bg-gray-400   md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto   {{ request()->is('faq*') ? 'active' : '' }}"
                        aria-current="page">FAQ</a>
                </li>
            </ul>


        </div>

        <div class="nav-view nav-desktop">
            <ul
                class="menu md:bg-transparent flex flex-col text-md p-4 mt-4 bg-gray-50  rounded-lg   md:flex-row md:space-x-8 md:mt-0 sm-text md:font-medium     ">
                <li>
                    <a href="/"
                        class="nav-button font-semibold pr-10 md:pr-3 md:pl-3 transition duration-300 {{ request()->is('/') ? 'active' : '' }}">
                        Beranda
                    </a>

                </li>

                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button font-semibold pr-10 md:pr-3 md:pl-3 transition duration-300   {{ request()->is('profil*') ? 'active' : '' }}">
                        <span>Profil</span>
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>



                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">

                        <li>
                            <a href="/profil/sejarah" class="block py-2 px-4 hover:bg-gray-100  ">Sejarah</a>
                        </li>
                        <li>
                            <a href="/profil/visimisi" class="block py-2 px-4 hover:bg-gray-100  ">Visi & Misi</a>
                        </li>
                        <li>
                            <a href="/profil/struktur" class="block py-2 px-4 hover:bg-gray-100  ">Struktur
                                Organisasi</a>
                        </li>
                        <li>
                            <a href="/profil/motto" class="block py-2 px-4 hover:bg-gray-100  ">Motto</a>
                        </li>
                        <li>
                            <a href="/profil/sk-pengelola-website" class="block py-2 px-4 hover:bg-gray-100  ">SK
                                Pengelola
                                Website</a>
                        </li>
                    </ul>
                </li>

                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300    {{ request()->is('layanan*') ? 'active' : '' }}    ">Layanan
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>


                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">


                        <li>
                            <a href="{{ route('maklumat') }}" class="block py-2 px-4 hover:bg-gray-100  ">Maklumat
                                Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ route('sp') }}" class="block py-2 px-4 hover:bg-gray-100  ">Standar
                                Pelayanan</a>
                        </li>
                        <li>
                            <a href="{{ route('skm') }}" class="block py-2 px-4 hover:bg-gray-100  ">Survey
                                Kepuasan
                                Masyarakat</a>
                        </li>

                        <li>
                            <a href="https://sippn.menpan.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">
                                SIPPN</a>
                        </li>

                        <li>
                            <a href="{{ route('informasilayanan') }}" class="block py-2 px-4 hover:bg-gray-100  ">
                                Informasi Layanan</a>
                        </li>
                    </ul>

                </li>


                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300    {{ request()->is('aduan*') ? 'active' : '' }}   ">Aduan
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </a>


                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">


                        <li>
                            <a target="_blank" rel="noopener" href="https://www.lapor.go.id/" class="block py-2 px-4 hover:bg-gray-100  ">SP4N</a>
                        </li>
                        <li>
                            <a target="_blank" rel="noopener" href="https://ulas.surakarta.go.id/"
                                class="block py-2 px-4 hover:bg-gray-100  ">ULAS</a>
                        </li>
                        <li>
                            <a target="_blank" rel="noopener" href="https://wa.me/6281225067171" class="block py-2 px-4 hover:bg-gray-100  ">Lapor
                                Mas Wali</a>
                        </li>
                        <li>
                            <a href="{{ route('skaduan') }}" class="block py-2 px-4 hover:bg-gray-100  ">SK
                                Pengelola
                                Aduan</a>
                        </li>

                        <li>
                            <a href="{{ route('grafikaduan') }}" class="block py-2 px-4 hover:bg-gray-100  ">
                                Grafik Aduan</a>
                        </li>
                    </ul>

                </li>


                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300   {{ request()->is('bidang*') ? 'active' : '' }}  ">Bidang
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg></a>



                    <!-- Dropdown bidang -->

                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">
                        <li>
                            <a href="{{ route('sekretariat') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Sekretariat</a>
                        </li>
                        <li>
                            <a href="{{ route('anggaran') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Anggaran</a>
                        </li>
                        <li>
                            <a href="{{ route('perbendaharaan') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Perbendaharaan dan Akuntansi</a>
                        </li>
                        <li>
                            <a href="{{ route('aset') }}" class="block py-2 px-4 hover:bg-gray-100  ">Aset</a>
                        </li>
                        <li>
                            <a href="{{ route('uptd') }}" class="block py-2 px-4 hover:bg-gray-100  ">UPTD</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="/artikel"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300  {{ request()->is('artikel*') ? 'active' : '' }}  ">Artikel</a>
                </li>

                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button  menu flex justify-between items-center py-2 pr-4 pl-3 w-full font-medium   {{ request()->is('ppid*') ? 'active' : '' }} md:text-zinc-200  rounded hover:bg-gray-400 transition duration-300  md:border-0 md:hover:text-white md:pr-3 md:pl-3 md:w-auto      ">PPID
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                    <!-- Dropdown menu -->

                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">
                        <li>
                            <a href="/ppid/informasi-berkala" class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Berkala</a>
                        </li>
                        <li>
                            <a href="{{ route('information.serta-merta') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Serta
                                Merta</a>
                        </li>
                        <li>
                            <a href="{{ route('information.setiap-saat') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Setiap
                                saat</a>
                        </li>
                        <li>
                            <a href="{{ route('information.di-kecualikan') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Informasi
                                Dikecualikan</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('information.public') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Daftar Informasi Publik</a>
                        </li> --}}
                        <li>
                            <a target="_blank" rel="noopener" href="https://simonik.surakarta.go.id/"
                                class="block py-2 px-4 hover:bg-gray-100  ">Permohonan Informasi</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('information.dasarhukumppid') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Dasar Hukum PPID</a>
                        </li> --}}
                        <li>
                            <a href="https://moniks.surakarta.go.id/" target="_blank"
                                class="block py-2 px-4 hover:bg-gray-100  ">SIMONIKS</a>
                        </li>
                    </ul>
                </li>

                <li class="group">
                    <a tabindex="0" role="button" aria-haspopup="true" aria-expanded="false"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300  {{ request()->is('produk-hukum*') ? 'active' : '' }}">Produk
                        Hukum
                        <svg class="ml-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                    <!-- Dropdown menu -->

                    <ul
                        class="menu py-1 text-md text-gray-700 absolute hidden rounded-md group-hover:block bg-white  duration-300">
                        <li>
                            <a href="{{ route('produkhukumperda') }}"
                                class="block py-2 px-4 hover:bg-gray-100  ">Produk Hukum
                                Perda</a>
                        </li>
                        <li>
                            <a href="{{ route('produkhukumperwali') }}"
                                class="block py-2 px-4 hover:bg-gray-100 ">Produk
                                Hukum Perwali</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('faq') }}"
                        class="nav-button flex  font-semibold  pr-10   md:text-zinc-200 md:hover:text-orange-400 md:pr-3 md:pl-3  transition duration-300  {{ request()->is('faq*') ? 'active' : '' }}"
                        aria-current="page">FAQ</a>
                </li>
            </ul>


        </div>
    </nav>


    <main id="konten-utama" tabindex="-1">
        @yield('content')
    </main>



    <footer class="ft" aria-labelledby="ft-judul">
        <h2 id="ft-judul" class="sr-only">Informasi BPKAD Kota Surakarta</h2>
        <div class="ft-isi">
            <div class="ft-grid">

                {{-- Identitas & sejarah singkat --}}
                <section aria-labelledby="ft-tentang">
                    <div class="ft-merek">
                        <img src="{{ asset('assets/local/logosurakarta.png') }}" alt="" width="44" height="44">
                        <div>
                            <strong>BPKAD Kota Surakarta</strong>
                            <span>Badan Pengelolaan Keuangan dan Aset Daerah</span>
                        </div>
                    </div>
                    <h2 id="ft-tentang" class="sr-only">Sejarah Singkat</h2>
                    <div class="ft-sejarah" id="short_his">
                        <span class="ft-sk penuh" aria-hidden="true"></span>
                        <span class="ft-sk penuh" aria-hidden="true"></span>
                        <span class="ft-sk penuh" aria-hidden="true"></span>
                        <span class="ft-sk pendek" aria-hidden="true"></span>
                    </div>
                    <a class="ft-selengkapnya" href="{{ route('sejarah') }}">Baca sejarah selengkapnya <span
                            aria-hidden="true">&rarr;</span></a>

                    <div class="ft-sosial">
                        <a class="ig" id="href_instagram" href="https://www.instagram.com/bpkad.surakarta/"
                            target="_blank" rel="noopener" aria-label="Instagram BPKAD Surakarta (membuka tab baru)"
                            title="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </a>
                        <a class="yt" id="href_youtube" href="https://www.youtube.com/channel/UCDZHy-Oso1XyJe1JH2pwclA"
                            target="_blank" rel="noopener" aria-label="YouTube BPKAD Surakarta (membuka tab baru)"
                            title="YouTube">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .6 12a31 31 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .4-4.8 31 31 0 0 0-.4-4.8zM9.7 15.1V8.9l5.8 3.1-5.8 3.1z" />
                            </svg>
                        </a>
                    </div>
                </section>

                {{-- Kontak --}}
                <section aria-labelledby="ft-kontak">
                    <h2 id="ft-kontak">Kontak</h2>
                    <ul class="ft-kontak">
                        <li>
                            <span class="ft-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>
                            </span>
                            <div>
                                <small>Email</small>
                                <a class="ft-nilai textEmail" href="#"><span class="ft-sk"
                                        aria-hidden="true"></span></a>
                            </div>
                        </li>
                        <li>
                            <span class="ft-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z" />
                                </svg>
                            </span>
                            <div>
                                <small>Telepon</small>
                                <a class="ft-nilai textPhone" href="#"><span class="ft-sk"
                                        aria-hidden="true"></span></a>
                            </div>
                        </li>
                        <li>
                            <span class="ft-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                            </span>
                            <div>
                                <small>Alamat</small>
                                <span class="ft-nilai textAddress"><span class="ft-sk"
                                        aria-hidden="true"></span><span class="ft-sk pendek"
                                        aria-hidden="true"></span></span>
                            </div>
                        </li>
                        <li>
                            <span class="ft-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 7v5l3 2" />
                                </svg>
                            </span>
                            <div>
                                <small>Jam Layanan</small>
                                <span class="ft-nilai textOfficeHours"><span class="ft-sk"
                                        aria-hidden="true"></span><span class="ft-sk pendek"
                                        aria-hidden="true"></span></span>
                            </div>
                        </li>
                    </ul>
                </section>

                {{-- Tautan cepat --}}
                <nav aria-labelledby="ft-tautan">
                    <h2 id="ft-tautan">Tautan Cepat</h2>
                    <ul class="ft-tautan">
                        <li><a href="{{ route('visimisi') }}">Visi &amp; Misi</a></li>
                        <li><a href="{{ route('structure') }}">Struktur Organisasi</a></li>
                        <li><a href="{{ route('maklumat') }}">Maklumat Pelayanan</a></li>
                        <li><a href="{{ route('information.periodic') }}">Informasi Publik (PPID)</a></li>
                        <li><a href="{{ url('/artikel') }}">Berita &amp; Artikel</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('aksesibilitas') }}">Pernyataan Aksesibilitas</a></li>
                    </ul>
                </nav>

                {{-- Lokasi --}}
                <section aria-labelledby="ft-lokasi">
                    <h2 id="ft-lokasi">Lokasi</h2>
                    <div class="ft-peta sk-wadah" style="--sk-tinggi: 0px" data-sk-label="Memuat peta...">
                        <iframe title="Peta lokasi kantor BPKAD Kota Surakarta"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.0550613015275!2d110.8284683!3d-7.5689763999999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a174d432153d7%3A0x83fb2dafaa28edb1!2sBPPKAD%20Aset%20Daerah%20Surakarta!5e0!3m2!1sen!2sid!4v1755619772389!5m2!1sen!2sid"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                    <a class="ft-peta-link" id="href_maps"
                        href="https://www.google.com/maps/search/?api=1&query=BPKAD+Kota+Surakarta" target="_blank"
                        rel="noopener">Buka di Google Maps <span aria-hidden="true">&#8599;</span><span
                            class="sr-only"> (membuka tab baru)</span></a>
                </section>
            </div>

            {{-- Statistik kunjungan --}}
            <div class="ft-statistik">
                <span class="ft-statistik-judul">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3v18h18" />
                        <path d="m7 15 4-4 3 3 5-6" />
                    </svg>
                    Statistik Kunjungan Website
                </span>
                <dl>
                    <div>
                        <dt>Hari ini</dt>
                        <dd>{{ number_format($todayVisitors ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Kemarin</dt>
                        <dd>{{ number_format($yesterdayVisitors ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Bulan ini</dt>
                        <dd>{{ number_format($thisMonthVisitors ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt>Total</dt>
                        <dd class="total">{{ number_format($totalVisitors ?? 0, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="ft-bawah">
            <div class="ft-bawah-isi">
                <p class="m-0">&copy; {{ date('Y') }} BPKAD Kota Surakarta. Hak cipta dilindungi.</p>
                <nav aria-label="Tautan kebijakan">
                    <a href="{{ route('aksesibilitas') }}">Pernyataan Aksesibilitas</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                </nav>
            </div>
        </div>
    </footer>



    {{-- Toolbar aksesibilitas (lokal, berbahasa Indonesia, dengan pembaca teks). Pintasan: Alt + A --}}
    <script src="{{ asset('js/aksesibilitas.js') }}" data-main="#konten-utama"
        data-statement-url="{{ route('aksesibilitas') }}" defer></script>


    <script>
        "use strict"

        document.addEventListener("DOMContentLoaded", () => {
            contact_profile();
            short_history();
        });

        function short_history() {
            const el = document.getElementById('short_his');
            fetch('{{ route('home.setting.json') }}')
                .then((response) => response.json())
                .then((data) => {
                    if (el) el.innerHTML = data?.history || '';
                })
                .catch(() => {
                    if (el) el.textContent = '';
                });
        }

        function contact_profile() {
            const isUrl = (v) => typeof v === 'string' && /^https?:\/\//i.test(v.trim());
            const setTeks = (sel, value, html) => {
                const el = document.querySelector(sel);
                if (!el) return null;
                if (html) el.innerHTML = value || '-';
                else el.textContent = value || '-';
                return el;
            };
            const setHref = (id, url) => {
                const el = document.getElementById(id);
                if (el && isUrl(url)) el.href = url.trim();
            };

            fetch('{{ route('contact.profile.json') }}')
                .then((response) => response.json())
                .then((data) => {
                    const email = setTeks('footer .textEmail', data?.email);
                    if (email && data?.email) email.href = 'mailto:' + String(data.email).trim();

                    const phone = setTeks('footer .textPhone', data?.phone);
                    if (phone && data?.phone) phone.href = 'tel:' + String(data.phone).replace(/[^0-9+]/g, '');

                    setTeks('footer .textAddress', data?.address, true);
                    setTeks('footer .textOfficeHours', data?.office_hours, true);

                    // Link sosial media & peta (hanya diganti bila URL di database valid)
                    let sosmed = data?.social_media || {};
                    if (typeof sosmed === 'string') {
                        try {
                            sosmed = JSON.parse(sosmed);
                        } catch (e) {
                            sosmed = {};
                        }
                    }
                    setHref('href_instagram', sosmed?.instagram);
                    setHref('href_youtube', sosmed?.youtube);
                    setHref('href_maps', data?.location);
                })
                .catch(() => {
                    document.querySelectorAll('footer .ft-nilai').forEach((el) => {
                        if (el.querySelector('.ft-sk')) el.textContent = '-';
                    });
                });
        }
    </script>

    <script src="{{ asset('/js/flowbite.js') }}"></script>
    <script src="{{ asset('/js/nav.js') }}"></script>
    <script src="{{ asset('assets/import/aos-master/dist/aos.js') }}"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggleButton = document.querySelector(".toggle-menu");
            const targetMenu = document.getElementById("mobile-menu");

            toggleButton.addEventListener("click", function() {
                if (targetMenu.classList.contains("block")) {
                    targetMenu.classList.remove("block");
                    targetMenu.classList.add("hidden");
                    toggleButton.setAttribute("aria-expanded", "false");

                } else {
                    targetMenu.classList.remove("hidden");
                    targetMenu.classList.add("block");
                    toggleButton.setAttribute("aria-expanded", "true");
                }
            });
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

            // Aksesibilitas: sinkronkan status buka/tutup dropdown untuk pembaca layar
            dropdownToggles.forEach(toggle => {
                const menu = toggle.nextElementSibling;
                if (!menu) return;
                toggle.setAttribute('aria-haspopup', 'true');
                const sync = () => toggle.setAttribute('aria-expanded', menu.classList.contains('hidden') ?
                    'false' : 'true');
                sync();
                new MutationObserver(sync).observe(menu, {
                    attributes: true,
                    attributeFilter: ['class']
                });
                // Escape menutup dropdown dan mengembalikan fokus ke tombolnya
                toggle.parentElement.addEventListener('keydown', e => {
                    if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                        menu.classList.add('hidden');
                        toggle.focus();
                    }
                });
            });

            const allMenus = () => Array.from(dropdownToggles)
                .map(t => t.nextElementSibling)
                .filter(Boolean);

            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const menu = this.nextElementSibling;
                    if (!menu) return;

                    // Tutup semua menu lain jika ada yang terbuka
                    allMenus().forEach(el => {
                        if (el !== menu) el.classList.add('hidden');
                    });

                    // Toggle menu terkait
                    menu.classList.toggle('hidden');
                });
            });

            // Menu desktop (hover): dukung keyboard
            document.querySelectorAll('.nav-desktop li.group').forEach(li => {
                const trigger = li.querySelector(':scope > a');
                if (!trigger) return;
                const setExpanded = (open) => trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                li.addEventListener('focusin', () => {
                    li.classList.remove('menu-tutup');
                    setExpanded(true);
                });
                li.addEventListener('focusout', e => {
                    if (!li.contains(e.relatedTarget)) setExpanded(false);
                });
                li.addEventListener('mouseenter', () => {
                    li.classList.remove('menu-tutup');
                    setExpanded(true);
                });
                li.addEventListener('mouseleave', () => setExpanded(li.contains(document.activeElement) && !li
                    .classList.contains('menu-tutup')));
                li.addEventListener('keydown', e => {
                    if (e.key === 'Escape') {
                        li.classList.add('menu-tutup');
                        trigger.focus();
                        setExpanded(false);
                    } else if ((e.key === 'Enter' || e.key === ' ') && e.target === trigger) {
                        e.preventDefault();
                        li.classList.toggle('menu-tutup');
                        const first = li.querySelector('ul a[href]');
                        if (!li.classList.contains('menu-tutup') && first) first.focus();
                        setExpanded(!li.classList.contains('menu-tutup'));
                    }
                });
            });

            // Aksesibilitas: Escape menutup modal gambar (halaman bidang)
            document.addEventListener('keydown', function(e) {
                const imgModal = document.getElementById('modal');
                if (e.key === 'Escape' && imgModal && !imgModal.classList.contains('hidden') &&
                    typeof closeModal === 'function') {
                    closeModal();
                }
            });

            // Klik di luar dropdown, tutup semua
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown-toggle')) {
                    allMenus().forEach(menu => {
                        if (!menu.contains(e.target)) menu.classList.add('hidden');
                    });
                }
            });
        });

        document.querySelectorAll('.berita-utama__content p').forEach(p => {
            const children = Array.from(p.childNodes);

            const onlyAllowed = children.every(child => {
                return (
                    (child.nodeType === 1 && (child.tagName === 'IMG' || child.tagName === 'BR')) ||
                    // <img> atau <br>
                    (child.nodeType === 3 && child.textContent.trim() === '') // text node kosong
                );
            });

            if (onlyAllowed) {
                p.style.display = 'none';
            }
        });
    </script>



    @yield('morejs')

    {{-- Tabel modern: bahasa Indonesia untuk DataTables + penyempurna tampilan .tbl-modern (lihat public/css/tabel.css) --}}
    <script>
        (function() {
            // Default DataTables (dijalankan sebelum $(document).ready di tiap halaman)
            if (window.jQuery && jQuery.fn && jQuery.fn.dataTable) {
                jQuery.extend(true, jQuery.fn.dataTable.defaults, {
                    language: {
                        search: '',
                        searchPlaceholder: 'Cari dokumen...',
                        lengthMenu: 'Tampilkan _MENU_ baris',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        infoFiltered: '(disaring dari _MAX_ data)',
                        zeroRecords: 'Data tidak ditemukan',
                        emptyTable: 'Belum ada data',
                        loadingRecords: 'Memuat...',
                        processing: 'Memproses...',
                        paginate: {
                            first: '«',
                            last: '»',
                            next: '›',
                            previous: '‹'
                        },
                        aria: {
                            sortAscending: ': urutkan naik',
                            sortDescending: ': urutkan turun'
                        }
                    }
                });
            }

            var IKON_UNDUH =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11m0 0-4-4m4 4 4-4M5 20h14"/></svg>';
            var IKON_BUKA =
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>';
            var TEKS_UNDUH = /^(download|unduh|document|dokumen|file|berkas)$/i;
            var TEKS_LINK = /^(link|tautan|lihat|buka)$/i;
            var TEKS_KOSONG = /^[-–—]?$/;

            function bersihkan(t) {
                // abaikan keterangan tersembunyi dari script tautan eksternal
                return (t || '').replace(/\(membuka tab baru\)/gi, '').replace(/\s+/g, ' ').trim();
            }

            function sempurnakanSel(sel, labelKolom, indexKolom) {
                if (sel.dataset.tbl) return;
                sel.dataset.tbl = '1';
                if (labelKolom && !sel.hasAttribute('colspan')) sel.setAttribute('data-label', labelKolom);

                var teks = bersihkan(sel.textContent);
                var tautan = sel.querySelectorAll('a[href]');

                // Satu tautan "Download/Link/Document" -> tombol
                if (tautan.length === 1 && bersihkan(tautan[0].textContent) === teks) {
                    var a = tautan[0];
                    var unduh = TEKS_UNDUH.test(teks);
                    if (unduh || TEKS_LINK.test(teks)) {
                        a.className = 'tbl-aksi ' + (unduh ? 'unduh' : 'buka');
                        a.removeAttribute('role');
                        a.setAttribute('target', '_blank');
                        a.setAttribute('rel', 'noopener');
                        a.innerHTML = (unduh ? IKON_UNDUH + 'Unduh' : IKON_BUKA + 'Buka');
                        var baris = bersihkan((sel.parentNode.querySelector('td:nth-child(2), th:nth-child(2)') || {})
                            .textContent);
                        a.setAttribute('aria-label', (unduh ? 'Unduh ' : 'Buka ') + (baris || 'dokumen') +
                            (labelKolom ? ' ' + labelKolom : '') + ' (membuka tab baru)');
                    }
                    return;
                }

                // "-" atau kosong -> label "Belum tersedia"
                if (!sel.hasAttribute('colspan') && !sel.querySelector('img, svg, input, button') && TEKS_KOSONG.test(
                        teks) && indexKolom > 0) {
                    sel.innerHTML = '<span class="tbl-kosong">Belum tersedia</span>';
                    return;
                }

                // Kolom pertama: nomor urut atau tahun
                if (indexKolom === 0) {
                    if (/^\d{4}$/.test(teks)) sel.innerHTML = '<span class="tbl-tahun">' + teks + '</span>';
                    else if (/^\d{1,3}$/.test(teks)) sel.classList.add('tbl-no');
                }
            }

            function sempurnakanTabel(tabel) {
                if (!tabel.dataset.tblBungkus && !tabel.closest('.dataTables_wrapper') && !tabel.classList.contains(
                        'dataTable')) {
                    // Tabel biasa dibungkus kartu bersudut
                    var bungkus = document.createElement('div');
                    bungkus.className = 'tbl-bungkus';
                    tabel.parentNode.insertBefore(bungkus, tabel);
                    bungkus.appendChild(tabel);
                }
                tabel.dataset.tblBungkus = '1';

                var label = [];
                tabel.querySelectorAll('thead tr:last-child th').forEach(function(th) {
                    label.push(bersihkan(th.textContent));
                });
                tabel.querySelectorAll('tbody tr').forEach(function(tr) {
                    if (tr.classList.contains('child')) return; // baris detail responsive DataTables
                    Array.prototype.forEach.call(tr.children, function(sel, i) {
                        sempurnakanSel(sel, label[i], i);
                    });
                });
            }

            function jalankan() {
                document.querySelectorAll('table.tbl-modern').forEach(sempurnakanTabel);
                // Baris detail responsive DataTables (tombol "+" di HP)
                document.querySelectorAll('table.tbl-modern tr.child li').forEach(function(li) {
                    var data = li.querySelector('.dtr-data');
                    if (data) sempurnakanSel(data, bersihkan((li.querySelector('.dtr-title') || {}).textContent), 1);
                });
            }

            // Ditunda sedikit: jQuery menjalankan $(document).ready (inisialisasi DataTables) setelah
            // DOMContentLoaded, jadi tabel DataTables jangan sampai dibungkus sebelum diinisialisasi.
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(jalankan, 50);
            });
            // DataTables menggambar ulang baris saat ganti halaman / pencarian
            if (window.jQuery) jQuery(document).on('draw.dt responsive-display.dt', function() {
                setTimeout(jalankan, 0);
            });
        })();
    </script>

    <script>
        AOS.init();
    </script>
</body>

</html>
