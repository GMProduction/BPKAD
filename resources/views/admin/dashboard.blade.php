@extends('admin.base')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endsection

@php
    $jam = (int) now()->format('G');
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
    $nama = Auth::user()->name ?? (Auth::user()->username ?? 'Admin');

    $tren = function ($kini, $banding) {
        if ($banding == 0) return $kini > 0 ? ['naik', 'baru'] : ['tetap', '—'];
        $p = round((($kini - $banding) / $banding) * 100);
        return [$p > 0 ? 'naik' : ($p < 0 ? 'turun' : 'tetap'), ($p > 0 ? '+' : '') . $p . '%'];
    };
    $trenHari = $tren($kunjungan['hariIni'], $kunjungan['kemarin']);
    $trenBulan = $tren($kunjungan['bulanIni'], $kunjungan['bulanLalu']);

    $jumlahTingkat = collect($pengingat)->countBy('tingkat');
    $labelTingkat = ['tinggi' => 'Segera', 'sedang' => 'Perlu dilengkapi', 'rendah' => 'Kerapian data'];
@endphp

@section('content')
    <div class="db">

        {{-- Sapaan & aksi cepat --}}
        <div class="db-kepala">
            <div>
                <h2>{{ $salam }}, {{ $nama }} 👋</h2>
                <p>{{ now()->translatedFormat('l, d F Y') }} · Berikut ringkasan website BPKAD Kota Surakarta.</p>
            </div>
            <div class="db-aksi">
                <a href="{{ route('admin.article.form') }}" class="db-tombol utama">
                    <span class="material-symbols-outlined" aria-hidden="true">add</span> Tambah Artikel
                </a>
                <a href="{{ route('admin.information.index') }}" class="db-tombol">
                    <span class="material-symbols-outlined" aria-hidden="true">upload_file</span> Unggah Dokumen PPID
                </a>
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="db-tombol">
                    <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span> Lihat Website
                </a>
            </div>
        </div>

        {{-- Ringkasan angka --}}
        <div class="db-kpi">
            <div class="db-kartu kpi">
                <span class="kpi-ikon biru"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></span>
                <div>
                    <p class="kpi-label">Pengunjung hari ini</p>
                    <p class="kpi-angka">{{ number_format($kunjungan['hariIni'], 0, ',', '.') }}</p>
                    <p class="kpi-tren {{ $trenHari[0] }}">{{ $trenHari[1] }} <span>dari kemarin</span></p>
                </div>
            </div>
            <div class="db-kartu kpi">
                <span class="kpi-ikon ungu"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span></span>
                <div>
                    <p class="kpi-label">Pengunjung bulan ini</p>
                    <p class="kpi-angka">{{ number_format($kunjungan['bulanIni'], 0, ',', '.') }}</p>
                    <p class="kpi-tren {{ $trenBulan[0] }}">{{ $trenBulan[1] }} <span>dari periode sama bulan lalu</span></p>
                </div>
            </div>
            <div class="db-kartu kpi">
                <span class="kpi-ikon oranye"><span class="material-symbols-outlined" aria-hidden="true">newspaper</span></span>
                <div>
                    <p class="kpi-label">Artikel</p>
                    <p class="kpi-angka">{{ number_format($artikel['total'], 0, ',', '.') }}</p>
                    <p class="kpi-tren {{ ($artikel['hari'] ?? 999) > 30 ? 'turun' : 'tetap' }}">
                        @if ($artikel['terakhir'])
                            Terakhir {{ $artikel['hari'] == 0 ? 'hari ini' : $artikel['hari'] . ' hari lalu' }}
                        @else
                            Belum ada artikel
                        @endif
                    </p>
                </div>
            </div>
            <div class="db-kartu kpi">
                <span class="kpi-ikon hijau"><span class="material-symbols-outlined" aria-hidden="true">folder_open</span></span>
                <div>
                    <p class="kpi-label">Dokumen PPID</p>
                    <p class="kpi-angka">{{ number_format($ppid['total'], 0, ',', '.') }}</p>
                    <p class="kpi-tren tetap">{{ $ppid['tahunIni'] }} <span>dokumen tahun {{ now()->year }}</span></p>
                </div>
            </div>
        </div>

        <div class="db-grid">
            <div class="db-kolom">
            {{-- Perlu dilengkapi --}}
            <section class="db-kartu db-pengingat" aria-labelledby="judulPengingat">
                <div class="db-kartu-kepala">
                    <h3 id="judulPengingat">
                        <span class="material-symbols-outlined" aria-hidden="true">notification_important</span>
                        Perlu Dilengkapi
                        @if (count($pengingat))
                            <span class="db-jumlah">{{ count($pengingat) }}</span>
                        @endif
                    </h3>
                    @if (count($pengingat))
                        <div class="db-saring" role="group" aria-label="Saring menurut tingkat">
                            <button type="button" class="aktif" data-saring="semua">Semua</button>
                            @foreach (['tinggi', 'sedang', 'rendah'] as $t)
                                @if ($jumlahTingkat[$t] ?? 0)
                                    <button type="button" data-saring="{{ $t }}">
                                        <i class="titik {{ $t }}" aria-hidden="true"></i>{{ $labelTingkat[$t] }}
                                        <b>{{ $jumlahTingkat[$t] }}</b>
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                @if (count($pengingat))
                    <p class="db-kecil" style="margin:-6px 0 14px;color:#64748b;line-height:1.5;">
                        Angka badge <strong>{{ count($pengingat) }}</strong> pada menu <strong>Dashboard</strong> di sidebar merupakan total seluruh data yang perlu dilengkapi atau dirapikan dari semua modul website.
                    </p>
                @endif

                @if (count($pengingat))
                    <ul class="db-daftar-pengingat">
                        @foreach ($pengingat as $p)
                            <li class="pg {{ $p['tingkat'] }}" data-tingkat="{{ $p['tingkat'] }}">
                                <span class="pg-ikon" aria-hidden="true">
                                    <span class="material-symbols-outlined">
                                        {{ $p['tingkat'] === 'tinggi' ? 'error' : ($p['tingkat'] === 'sedang' ? 'warning' : 'info') }}
                                    </span>
                                </span>
                                <div class="pg-isi">
                                    <p class="pg-judul">
                                        <span class="sr-only">{{ $labelTingkat[$p['tingkat']] }}: </span>{{ $p['judul'] }}
                                    </p>
                                    <p class="pg-detail">{{ $p['detail'] }}</p>
                                    @if (!empty($p['rincian']))
                                        <ul class="pg-rincian">
                                            @foreach ($p['rincian'] as $r)
                                                <li><a href="{{ $r['url'] }}">{{ $r['label'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <a href="{{ $p['url'] }}" class="pg-aksi">{{ $p['aksi'] }}
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="db-kosong">
                        <span class="material-symbols-outlined" aria-hidden="true">task_alt</span>
                        <p><strong>Semua data lengkap.</strong> Tidak ada yang perlu dilengkapi saat ini.</p>
                    </div>
                @endif
            </section>

            </div>

            <div class="db-kolom">
            {{-- Grafik kunjungan --}}
            <section class="db-kartu db-grafik" aria-labelledby="judulGrafik">
                <div class="db-kartu-kepala">
                    <h3 id="judulGrafik">
                        <span class="material-symbols-outlined" aria-hidden="true">monitoring</span>
                        Kunjungan 30 Hari Terakhir
                    </h3>
                    <span class="db-kecil">Total {{ number_format(array_sum($grafik['data']), 0, ',', '.') }} kunjungan</span>
                </div>
                <div class="db-kanvas">
                    <canvas id="grafikKunjungan" role="img"
                        aria-label="Grafik kunjungan website 30 hari terakhir, total {{ array_sum($grafik['data']) }} kunjungan"></canvas>
                </div>
            </section>

            {{-- Artikel terbaru --}}
            <section class="db-kartu" aria-labelledby="judulArtikel">
                <div class="db-kartu-kepala">
                    <h3 id="judulArtikel">
                        <span class="material-symbols-outlined" aria-hidden="true">article</span>
                        Artikel Terbaru
                    </h3>
                    <a href="{{ route('admin.article') }}" class="db-tautan">Semua artikel</a>
                </div>
                @if ($artikel['terbaru']->count())
                    <ul class="db-daftar">
                        @foreach ($artikel['terbaru'] as $a)
                            <li>
                                <div class="db-daftar-isi">
                                    <p class="db-daftar-judul">{{ $a->title }}</p>
                                    <p class="db-kecil">
                                        {{ $a->date ? \Carbon\Carbon::parse($a->date)->translatedFormat('d F Y') : '-' }}</p>
                                </div>
                                <div class="db-daftar-aksi">
                                    <a href="{{ route('article.detail', $a->slug) }}" target="_blank" rel="noopener"
                                        class="db-ikon-tombol" title="Lihat di website"
                                        aria-label="Lihat {{ $a->title }} di website">
                                        <span class="material-symbols-outlined" aria-hidden="true">visibility</span></a>
                                    <a href="{{ route('admin.article.form', ['q' => $a->id]) }}" class="db-ikon-tombol"
                                        title="Ubah" aria-label="Ubah {{ $a->title }}">
                                        <span class="material-symbols-outlined" aria-hidden="true">edit</span></a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="db-kosong-kecil">Belum ada artikel.</p>
                @endif
            </section>

            {{-- Halaman populer --}}
            <section class="db-kartu" aria-labelledby="judulPopuler">
                <div class="db-kartu-kepala">
                    <h3 id="judulPopuler">
                        <span class="material-symbols-outlined" aria-hidden="true">local_fire_department</span>
                        Halaman Paling Sering Dibuka
                    </h3>
                    <span class="db-kecil">30 hari</span>
                </div>
                @if ($populer->count())
                    @php $maks = max(1, $populer->max('jml')); @endphp
                    <ul class="db-populer">
                        @foreach ($populer as $h)
                            <li>
                                <div class="db-populer-baris">
                                    <a href="{{ url($h->page) }}" target="_blank" rel="noopener">{{ $h->page === '/' ? 'Beranda (/)' : $h->page }}</a>
                                    <b>{{ number_format($h->jml, 0, ',', '.') }}</b>
                                </div>
                                <span class="db-bar"><i style="width: {{ round($h->jml / $maks * 100) }}%"></i></span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="db-kosong-kecil">Data halaman mulai tercatat sejak pembaruan sistem kunjungan — akan
                        terisi seiring waktu.</p>
                @endif
            </section>
            </div>
        </div>
    </div>
@endsection

@section('morejs')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        (function() {
            // Saring pengingat menurut tingkat
            const tombol = document.querySelectorAll('.db-saring button');
            tombol.forEach((b) => b.addEventListener('click', function() {
                tombol.forEach((x) => x.classList.toggle('aktif', x === b));
                const t = b.dataset.saring;
                document.querySelectorAll('.db-daftar-pengingat > li').forEach((li) => {
                    li.hidden = t !== 'semua' && li.dataset.tingkat !== t;
                });
            }));

            // Grafik kunjungan
            const el = document.getElementById('grafikKunjungan');
            if (!el || !window.Chart) return;
            const ctx = el.getContext('2d');
            const gradasi = ctx.createLinearGradient(0, 0, 0, 260);
            gradasi.addColorStop(0, 'rgba(255, 68, 0, .22)');
            gradasi.addColorStop(1, 'rgba(255, 68, 0, 0)');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($grafik['label']),
                    datasets: [{
                        label: 'Kunjungan',
                        data: @json($grafik['data']),
                        borderColor: '#ff4400',
                        backgroundColor: gradasi,
                        borderWidth: 2.5,
                        fill: true,
                        tension: .35,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ff4400'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: (c) => c.parsed.y + ' kunjungan'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                maxTicksLimit: 8,
                                font: {
                                    family: 'Poppins',
                                    size: 11
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9'
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                precision: 0,
                                font: {
                                    family: 'Poppins',
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        })();
    </script>
@endsection
