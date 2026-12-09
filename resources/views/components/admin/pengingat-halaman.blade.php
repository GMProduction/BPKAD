{{--
    Komponen Pengingat Halaman (Penjelasan Angka Badge Sidebar).
    Menjelaskan kepada pengguna arti angka badge pada menu sidebar saat halaman tersebut dibuka.
    Jika tidak ada data yang perlu dilengkapi (daftar kosong), komponen ini tidak menampilkan apapun.

    Penggunaan:
    <x-admin.pengingat-halaman />                   (otomatis deteksi menu dari route)
    <x-admin.pengingat-halaman menu="informasi" />  (manual spesifik)
--}}
@props(['menu' => null, 'judul' => null])

@php
    if (!$menu) {
        if (Request::is('admin/informasi*')) {
            $menu = 'informasi';
            $judulDefault = 'Informasi Publik';
        } elseif (Request::is('admin/artikel*')) {
            $menu = 'artikel';
            $judulDefault = 'Artikel';
        } elseif (Request::is('admin/kustomisasi-layanan*')) {
            $menu = 'layanan';
            $judulDefault = 'Layanan';
        } elseif (Request::is('admin/kustomisasi-aduan*')) {
            $menu = 'aduan';
            $judulDefault = 'Aduan';
        } elseif (Request::is('admin/kustomisasi-produkhukum*')) {
            $menu = 'produkhukum';
            $judulDefault = 'Produk Hukum';
        } elseif (Request::is('admin/kustomisasi-slider*')) {
            $menu = 'slider';
            $judulDefault = 'Slider';
        } elseif (Request::is('admin/kustomisasi-sejarah*')) {
            $menu = 'sejarah';
            $judulDefault = 'Sejarah';
        } elseif (Request::is('admin/kustomisasi-profil*')) {
            $menu = 'profil';
            $judulDefault = 'Profil';
        } elseif (Request::is('admin/kustomisasi-bidang*')) {
            $menu = 'bidang';
            $judulDefault = 'Bidang';
        } elseif (Request::is('admin/kustomisasi-aplikasi-online*')) {
            $menu = 'aplikasi';
            $judulDefault = 'Aplikasi Online';
        } elseif (Request::is('admin/kustomisasi-kontak-profil*')) {
            $menu = 'kontak';
            $judulDefault = 'Kontak Profil';
        } elseif (Request::is('admin/kustomisasi-video-youtube*')) {
            $menu = 'youtube';
            $judulDefault = 'Video YouTube';
        } elseif (Request::is('admin/kustomisasi-faq*')) {
            $menu = 'faq';
            $judulDefault = 'FAQ';
        }
    }
    $judulMenu = $judul ?? ($judulDefault ?? 'Halaman Ini');

    $daftar = $menu ? (new \App\Services\PengingatData())->untukMenu($menu) : [];
@endphp

@if (!empty($daftar))
    @php
        $total = count($daftar);
        $adaTinggi = collect($daftar)->contains(fn($p) => $p['tingkat'] === 'tinggi');
        $jumlahTingkat = collect($daftar)->countBy('tingkat');
        $idElemen = 'adm-pengingat-isi-' . $menu;
    @endphp

    <section class="adm-pengingat {{ $adaTinggi ? 'adm-pengingat--tinggi' : '' }}" aria-labelledby="judul-pengingat-{{ $menu }}">
        <header class="adm-pengingat__kepala">
            <div class="adm-pengingat__identitas">
                <span class="adm-pengingat__ikon" aria-hidden="true">
                    <span class="material-symbols-outlined">{{ $adaTinggi ? 'notification_important' : 'info' }}</span>
                </span>
                <div class="adm-pengingat__judul-grup">
                    <div class="adm-pengingat__judul-baris">
                        <h3 class="adm-pengingat__judul" id="judul-pengingat-{{ $menu }}">
                            Keterangan Pengingat Data
                        </h3>
                        <span class="adm-pengingat__badge {{ $adaTinggi ? 'adm-pengingat__badge--tinggi' : '' }}"
                              title="{{ $total }} hal perlu dilengkapi pada menu {{ $judulMenu }}">
                            {{ $total }}
                        </span>
                        <div class="adm-pengingat__ringkasan">
                            @if ($jumlahTingkat['tinggi'] ?? 0)
                                <x-admin.lencana warna="merah" ikon="error">{{ $jumlahTingkat['tinggi'] }} Segera</x-admin.lencana>
                            @endif
                            @if ($jumlahTingkat['sedang'] ?? 0)
                                <x-admin.lencana warna="oranye" ikon="warning">{{ $jumlahTingkat['sedang'] }} Perlu Dilengkapi</x-admin.lencana>
                            @endif
                            @if ($jumlahTingkat['rendah'] ?? 0)
                                <x-admin.lencana warna="biru" ikon="info">{{ $jumlahTingkat['rendah'] }} Kerapian Data</x-admin.lencana>
                            @endif
                        </div>
                    </div>
                    <p class="adm-pengingat__deskripsi">
                        Angka badge <strong>{{ $total }}</strong> pada menu <strong>{{ $judulMenu }}</strong> di sidebar menandakan ada <strong>{{ $total }} hal</strong> yang perlu Anda lengkapi atau periksa pada modul ini agar informasi di website selalu mutakhir:
                    </p>
                </div>
            </div>

            <div class="adm-pengingat__aksi-kepala">
                <x-admin.tombol varian="garis" ukuran="kecil" ikon="expand_less"
                    class="adm-pengingat__toggle" data-target="{{ $idElemen }}"
                    title="Sembunyikan atau tampilkan rincian pengingat">
                    Sembunyikan
                </x-admin.tombol>
            </div>
        </header>

        <div class="adm-pengingat__isi" id="{{ $idElemen }}">
            <ul class="adm-pengingat__daftar">
                @foreach ($daftar as $p)
                    <li class="adm-pengingat__item adm-pengingat__item--{{ $p['tingkat'] }}">
                        <div class="adm-pengingat__item-ikon" aria-hidden="true">
                            <span class="material-symbols-outlined">
                                {{ $p['tingkat'] === 'tinggi' ? 'error' : ($p['tingkat'] === 'sedang' ? 'warning' : 'info') }}
                            </span>
                        </div>
                        <div class="adm-pengingat__item-konten">
                            <div class="adm-pengingat__item-kepala">
                                <x-admin.lencana :warna="$p['tingkat'] === 'tinggi' ? 'merah' : ($p['tingkat'] === 'sedang' ? 'oranye' : 'biru')">
                                    {{ $p['tingkat'] === 'tinggi' ? 'Segera' : ($p['tingkat'] === 'sedang' ? 'Perlu Dilengkapi' : 'Kerapian Data') }}
                                </x-admin.lencana>
                                <h4 class="adm-pengingat__item-judul">{{ $p['judul'] }}</h4>
                            </div>
                            <p class="adm-pengingat__item-detail">{{ $p['detail'] }}</p>
                            @if (!empty($p['rincian']))
                                <ul class="adm-pengingat__rincian">
                                    @foreach ($p['rincian'] as $r)
                                        <li>
                                            <a href="{{ $r['url'] }}">
                                                <span class="material-symbols-outlined" style="font-size:16px">arrow_right</span>
                                                {{ $r['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if (!empty($p['aksi']) && !empty($p['url']))
                            <div class="adm-pengingat__item-aksi">
                                <x-admin.tombol varian="garis" ukuran="kecil" ikon="arrow_forward" href="{{ $p['url'] }}">
                                    {{ $p['aksi'] }}
                                </x-admin.tombol>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @once
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // 1. Toggle sembunyikan/tampilkan rincian pengingat
                document.querySelectorAll('.adm-pengingat__toggle').forEach(function (btn) {
                    const targetId = btn.getAttribute('data-target');
                    const isi = document.getElementById(targetId);
                    if (!isi) return;

                    const key = 'adm_sembunyi_' + targetId;
                    if (sessionStorage.getItem(key) === '1') {
                        isi.hidden = true;
                        btn.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">expand_more</span> Tampilkan Rincian';
                    }

                    btn.addEventListener('click', function () {
                        const sembunyi = !isi.hidden;
                        isi.hidden = sembunyi;
                        sessionStorage.setItem(key, sembunyi ? '1' : '0');
                        btn.innerHTML = sembunyi
                            ? '<span class="material-symbols-outlined" aria-hidden="true">expand_more</span> Tampilkan Rincian'
                            : '<span class="material-symbols-outlined" aria-hidden="true">expand_less</span> Sembunyikan';
                    });
                });

                // 2. Klik aksi pengingat yang menuju ke tab di halaman yang sama
                document.addEventListener('click', function (e) {
                    const link = e.target.closest('.adm-pengingat__item-aksi a, .adm-pengingat__rincian a');
                    if (!link) return;
                    const href = link.getAttribute('href');
                    if (!href || !href.includes('#')) return;

                    try {
                        const url = new URL(link.href, window.location.origin);
                        if (url.pathname === window.location.pathname && url.hash) {
                            const hash = url.hash.replace('#', '');
                            const tabBtn = document.querySelector(
                                `[data-tab="${hash}"], #${hash}-tab, [data-bs-target="#${hash}"], [href="#${hash}"]`
                            );
                            if (tabBtn) {
                                e.preventDefault();
                                tabBtn.click();
                                const target = document.getElementById(hash) || document.getElementById('panel-' + hash) || tabBtn;
                                if (target) {
                                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                }
                                history.replaceState(null, '', url.hash);
                            }
                        }
                    } catch (err) {}
                });
            });
        </script>
    @endonce
@endif
