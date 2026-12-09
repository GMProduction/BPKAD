@php
    // $menuKustom dikirim dari admin/base.blade.php (dipakai bersama sidebar & navbar)
    $menuKustom = $menuKustom ?? [];
    $pengingatMenu = $pengingatMenu ?? [];
    $kunciPengingat = ['customize.layanan' => 'layanan', 'customize.aduan' => 'aduan', 'customize.produkhukum' => 'produkhukum'];
    $totalPengingat = array_sum(array_column($pengingatMenu, 'n'));
    $adaTinggi = collect($pengingatMenu)->contains(fn($x) => $x['tinggi'] ?? false);
    // Badge jumlah pengingat data (merah bila ada yang mendesak)
    $badge = function ($kunci) use ($pengingatMenu) {
        $x = $pengingatMenu[$kunci] ?? null;
        if (!$x || !$x['n']) return '';
        $kelas = $x['tinggi'] ? 'sb-badge tinggi' : 'sb-badge';
        return '<span class="' . $kelas . '" title="' . $x['n'] . ' data perlu dilengkapi / diperiksa (klik menu untuk melihat rincian)"><span class="sr-only">, </span>' . $x['n'] . '<span class="sr-only"> data perlu dilengkapi</span></span>';
    };
@endphp

<aside class="sidebar sb" id="sbAdmin" aria-label="Navigasi panel admin">
    {{-- Identitas --}}
    <div class="sb-merek">
        <a href="{{ route('dashboard') }}" class="sb-merek-link" aria-label="BPKAD Admin, ke Dashboard">
            <span class="sb-logo"><img src="{{ asset('assets/local/logobpkad.png') }}" alt=""></span>
            <span class="sb-merek-teks">
                <strong>BPKAD Admin</strong>
                <small>Panel Pengelola Website</small>
            </span>
        </a>
        <button type="button" class="sb-tutup-hp" id="sbTutup" aria-label="Tutup menu">
            <span class="material-symbols-outlined" aria-hidden="true">close</span>
        </button>
    </div>

    {{-- Menu --}}
    <nav class="sb-menu">
        <ul class="sb-atas">
            <li>
                <a href="{{ route('dashboard') }}" data-label="Dashboard"
                    class="sb-link {{ Request::is('admin') || Request::is('admin/dashboard') ? 'aktif' : '' }}"
                    @if (Request::is('admin') || Request::is('admin/dashboard')) aria-current="page" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">space_dashboard</span>
                    <span class="sb-teks">Dashboard</span>
                    @if ($totalPengingat)
                        <span class="sb-badge {{ $adaTinggi ? 'tinggi' : '' }}" title="Total {{ $totalPengingat }} data perlu dilengkapi / diperiksa di seluruh website (klik untuk melihat rincian)"><span
                                class="sr-only">, </span>{{ $totalPengingat }}<span class="sr-only"> data perlu dilengkapi</span></span>
                    @endif
                </a>
            </li>
        </ul>

        <p class="sb-judul">Konten</p>
        <ul>
            <li>
                <a href="{{ route('admin.information.index') }}" data-label="Informasi Publik"
                    class="sb-link {{ Request::is('admin/informasi*') ? 'aktif' : '' }}"
                    @if (Request::is('admin/informasi*')) aria-current="page" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">folder_open</span>
                    <span class="sb-teks">Informasi Publik</span>
                    {!! $badge('informasi') !!}
                </a>
            </li>
            <li>
                <a href="{{ route('admin.article') }}" data-label="Artikel"
                    class="sb-link {{ Request::is('admin/artikel*') ? 'aktif' : '' }}"
                    @if (Request::is('admin/artikel*')) aria-current="page" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">newspaper</span>
                    <span class="sb-teks">Artikel</span>
                    {!! $badge('artikel') !!}
                </a>
            </li>
        </ul>

        <p class="sb-judul">Kustomisasi Website</p>
        <ul id="sbKustom">
            @foreach ($menuKustom as $item)
                @php $aktif = Request::is($item['match']); @endphp
                <li>
                    <a href="{{ route($item['route']) }}" data-label="{{ $item['label'] }}"
                        class="sb-link {{ $aktif ? 'aktif' : '' }}"
                        @if ($aktif) aria-current="page" @endif>
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span class="sb-teks">{{ $item['label'] }}</span>
                        {!! isset($kunciPengingat[$item['route']]) ? $badge($kunciPengingat[$item['route']]) : '' !!}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Bawah --}}
    <div class="sb-bawah">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="sb-link sb-situs" data-label="Lihat Website">
            <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
            <span class="sb-teks">Lihat Website</span>
            <span class="sr-only">(membuka tab baru)</span>
        </a>
        <div class="sb-pengguna">
            <span class="sb-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name ?? (Auth::user()->username ?? 'A'), 0, 1)) }}</span>
            <span class="sb-pengguna-teks">
                <strong>{{ Auth::user()->name ?? (Auth::user()->username ?? 'Admin') }}</strong>
                <small>{{ ucfirst(Auth::user()->role ?? 'Administrator') }}</small>
            </span>
            <a href="{{ route('logout') }}" class="sb-keluar" title="Keluar" aria-label="Keluar dari panel admin">
                <span class="material-symbols-outlined" aria-hidden="true">logout</span>
            </a>
        </div>
    </div>
</aside>
<div class="sb-latar" id="sbLatar" hidden></div>
