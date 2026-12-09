@php
    // Daftar menu kustomisasi (dipakai sidebar & judul navbar)
    $menuKustom = [
        ['label' => 'Slider', 'icon' => 'view_carousel', 'route' => 'customize.slider', 'match' => 'admin/kustomisasi-slider*'],
        ['label' => 'Sejarah', 'icon' => 'history_edu', 'route' => 'customize.home', 'match' => 'admin/kustomisasi-sejarah*'],
        ['label' => 'Profil', 'icon' => 'account_balance', 'route' => 'customize.profile', 'match' => 'admin/kustomisasi-profil*'],
        ['label' => 'Bidang', 'icon' => 'apartment', 'route' => 'customize.bidang', 'match' => 'admin/kustomisasi-bidang*'],
        ['label' => 'Aplikasi Online', 'icon' => 'apps', 'route' => 'customize.aplikasi.online', 'match' => 'admin/kustomisasi-aplikasi-online*'],
        ['label' => 'Kontak Profil', 'icon' => 'contact_phone', 'route' => 'customize.contact.profile', 'match' => 'admin/kustomisasi-kontak-profil*'],
        ['label' => 'Video YouTube', 'icon' => 'smart_display', 'route' => 'customize.youtube', 'match' => 'admin/kustomisasi-video-youtube*'],
        ['label' => 'Layanan', 'icon' => 'support_agent', 'route' => 'customize.layanan', 'match' => 'admin/kustomisasi-layanan*'],
        ['label' => 'Aduan', 'icon' => 'campaign', 'route' => 'customize.aduan', 'match' => 'admin/kustomisasi-aduan*'],
        ['label' => 'Produk Hukum', 'icon' => 'gavel', 'route' => 'customize.produkhukum', 'match' => 'admin/kustomisasi-produkhukum*'],
        ['label' => 'FAQ', 'icon' => 'quiz', 'route' => 'customize.faq', 'match' => 'admin/kustomisasi-faq*'],
    ];

    // Jumlah pengingat data per menu (badge di sidebar) — lihat App\Services\PengingatData
    $pengingatMenu = [];
    try {
        foreach ((new \App\Services\PengingatData())->semua() as $p) {
            $k = $p['menu'];
            $pengingatMenu[$k]['n'] = ($pengingatMenu[$k]['n'] ?? 0) + 1;
            $pengingatMenu[$k]['tinggi'] = ($pengingatMenu[$k]['tinggi'] ?? false) || $p['tingkat'] === 'tinggi';
        }
    } catch (\Throwable $e) {
        report($e);
    }

    // Judul halaman yang sedang dibuka
    $nav = ['grup' => null, 'grupUrl' => null, 'judul' => 'Panel Admin', 'judulUrl' => null, 'ikon' => 'dashboard', 'sub' => null];
    if (Request::is('admin') || Request::is('admin/dashboard')) {
        $nav = array_merge($nav, ['judul' => 'Dashboard', 'ikon' => 'space_dashboard']);
    } elseif (Request::is('admin/informasi*')) {
        $nav = array_merge($nav, ['grup' => 'Konten', 'judul' => 'Informasi Publik', 'judulUrl' => route('admin.information.index'), 'ikon' => 'folder_open']);
        if (Request::is('admin/informasi/*/informasi-berkala*')) $nav['sub'] = 'Informasi Berkala';
        elseif (Request::is('admin/informasi/*')) $nav['sub'] = 'Detail';
    } elseif (Request::is('admin/artikel*')) {
        $nav = array_merge($nav, ['grup' => 'Konten', 'judul' => 'Artikel', 'judulUrl' => route('admin.article'), 'ikon' => 'newspaper']);
        if (Request::is('admin/artikel/artikel-form*')) $nav['sub'] = request('q') ? 'Ubah Artikel' : 'Tambah Artikel';
    } elseif (Request::is('admin/aspirasi*')) {
        $nav = array_merge($nav, ['grup' => 'Konten', 'judul' => 'Aspirasi', 'ikon' => 'forum']);
    } else {
        foreach ($menuKustom as $m) {
            if (Request::is($m['match'])) {
                $nav = array_merge($nav, ['judul' => $m['label'], 'judulUrl' => route($m['route']), 'ikon' => $m['icon']]);
                if (Request::is('admin/kustomisasi-*/form*')) $nav['sub'] = request('id') ? 'Ubah Data' : 'Tambah Data';
                elseif (Request::is('admin/kustomisasi-*/image*')) $nav['sub'] = 'Gambar';
                elseif (Request::is('admin/kustomisasi-layanan/layanan-masyarakat*')) $nav['sub'] = 'Layanan Masyarakat';
                break;
            }
        }
    }
    $judulTab = $nav['sub'] ? $nav['sub'] . ' · ' . $nav['judul'] : $nav['judul'];
@endphp
<!DOCTYPE html>

<head>
    @yield('head')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@hasSection('judul')@yield('judul')@else{{ $judulTab }}@endif · BPKAD Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <script type="text/javascript" src="//code.jquery.com/jquery-3.6.0.min.js"></script>


    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">


    {{-- ADMIN GENOSSTYLE --}}
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="{{ asset('css/appstyle/admin-genosstyle.css') }}" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/admin-komponen.css') }}" type="text/css">
    <script>
        // Bahasa Indonesia untuk DataTables di semua halaman admin: DataTable({ language: ADM_DT_BAHASA })
        window.ADM_DT_BAHASA = {
            search: '',
            searchPlaceholder: 'Cari...',
            lengthMenu: '_MENU_ baris',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            paginate: { first: '«', last: '»', next: '›', previous: '‹' }
        };
        // Tata letak DataTables seragam: pencarian di atas, jumlah baris + info + halaman sebaris di bawah
        window.ADM_DT_TATA = {
            topStart: 'search',
            topEnd: null,
            bottomStart: ['pageLength', 'info'],
            bottomEnd: 'paging'
        };
    </script>



    {{-- ICON --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    @yield('css')
</head>

<div class="d-flex admin ">
    @include('admin.partials.sidebar', ['menuKustom' => $menuKustom, 'pengingatMenu' => $pengingatMenu])

    {{-- CONTENT --}}
    <div class="gen-body">
        <div class="gen-nav">
            <div class="start">
                <button type="button" class="sb-buka-hp" aria-label="Buka menu" aria-controls="sbAdmin">
                    <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                </button>
                <a class="nav-button" role="button" tabindex="0" aria-label="Lipat / bentangkan sidebar">
                    <span class="iconfwd material-symbols-outlined">
                        arrow_forward
                    </span>
                    <span class="iconback material-symbols-outlined">
                        arrow_back
                    </span>
                </a>

                <div class="nb-judul">
                    <span class="nb-ikon" aria-hidden="true">
                        <span class="material-symbols-outlined">{{ $nav['ikon'] }}</span>
                    </span>
                    <div class="nb-teks">
                        @if ($nav['grup'] || $nav['sub'])
                            <nav class="nb-remah" aria-label="Breadcrumb">
                                <ol>
                                    @if ($nav['grup'])
                                        <li>
                                            @if ($nav['grupUrl'])
                                                <a href="{{ $nav['grupUrl'] }}">{{ $nav['grup'] }}</a>
                                            @else
                                                <span>{{ $nav['grup'] }}</span>
                                            @endif
                                        </li>
                                    @endif
                                    @if ($nav['sub'])
                                        <li><a href="{{ $nav['judulUrl'] }}">{{ $nav['judul'] }}</a></li>
                                    @endif
                                </ol>
                            </nav>
                        @endif
                        <h1>@hasSection('judul')@yield('judul')@else{{ $nav['sub'] ?? $nav['judul'] }}@endif</h1>
                    </div>
                </div>


            </div>

            <div class="end">

                <div class="dropdown">
                    <div class="profile-button">
                        <div class="content">

                            <a id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('assets/local/account.jpg') }}" />
                            </a>

                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <p class="user">Admin</p>
                                {{-- <p class="email">user@gmail.com</p> --}}
                                <hr>
                                <a class="logout" href="/logout">Logout</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="gen-content">
            @yield('content')
        </div>
    </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
</script>
<script src="{{ asset('js/admin-genosstyle.js') }}"></script>
<script>
    // Sidebar admin: grup buka-tutup, ingat status lipat, tooltip saat dilipat, drawer di HP
    (function() {
        const admin = document.querySelector('.admin');
        const sb = document.getElementById('sbAdmin');
        if (!admin || !sb) return;
        const latar = document.getElementById('sbLatar');
        const KUNCI = 'bpkad-admin-sidebar-lipat';

        // Pulihkan status lipat (desktop)
        try {
            if (localStorage.getItem(KUNCI) === '1') admin.classList.add('minimize');
        } catch (e) {}
        new MutationObserver(function() {
            try {
                localStorage.setItem(KUNCI, admin.classList.contains('minimize') ? '1' : '0');
            } catch (e) {}
        }).observe(admin, {
            attributes: true,
            attributeFilter: ['class']
        });

        // Buka tab Bootstrap sesuai #hash di alamat (mis. dari tautan pengingat dashboard)
        if (location.hash && window.bootstrap) {
            const tab = document.querySelector('[data-bs-toggle="tab"][data-bs-target="' + CSS.escape(location.hash) + '"]');
            if (tab) bootstrap.Tab.getOrCreateInstance(tab).show();
        }

        // Tooltip label saat sidebar dilipat
        let tip = null;
        const desktop = () => window.matchMedia('(min-width: 992px)').matches;
        sb.addEventListener('mouseover', function(e) {
            const link = e.target.closest('[data-label], .sb-keluar');
            if (!link || !admin.classList.contains('minimize') || !desktop()) return;
            const r = link.getBoundingClientRect();
            if (!tip) {
                tip = document.createElement('div');
                tip.className = 'sb-tooltip';
                tip.setAttribute('role', 'tooltip');
                document.body.appendChild(tip);
            }
            tip.textContent = link.getAttribute('data-label') || link.getAttribute('title') || '';
            tip.style.left = (r.right + 10) + 'px';
            tip.style.top = (r.top + r.height / 2) + 'px';
            tip.hidden = false;
        });
        sb.addEventListener('mouseout', function(e) {
            if (tip && !sb.contains(e.relatedTarget)) tip.hidden = true;
            else if (tip && !e.relatedTarget?.closest?.('[data-label], .sb-keluar')) tip.hidden = true;
        });

        // Drawer HP
        function buka() {
            admin.classList.add('sb-terbuka');
            latar.hidden = false;
            document.body.style.overflow = 'hidden';
            const pertama = sb.querySelector('.sb-link.aktif') || sb.querySelector('.sb-link');
            if (pertama) pertama.focus();
        }

        function tutup() {
            admin.classList.remove('sb-terbuka');
            latar.hidden = true;
            document.body.style.overflow = '';
        }
        document.querySelectorAll('.sb-buka-hp').forEach((b) => b.addEventListener('click', buka));
        document.getElementById('sbTutup')?.addEventListener('click', tutup);
        latar.addEventListener('click', tutup);
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && admin.classList.contains('sb-terbuka')) tutup();
        });
        window.addEventListener('resize', function() {
            if (desktop()) tutup();
        });
    })();
</script>

@yield('morejs')
</body>

</html>
