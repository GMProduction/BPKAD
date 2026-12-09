<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintCalculation;
use App\Models\InformationCategory;
use App\Models\InformationDetail;
use App\Models\PublicService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Pengecekan otomatis data yang masih kosong / terlambat / janggal untuk dashboard admin.
 *
 * Aturan (disepakati 23 Nov 2026):
 * - Rentang yang dicek: tahun berjalan & 1 tahun sebelumnya.
 * - Dokumen triwulan terlambat 1 bulan setelah triwulan berakhir.
 * - Dokumen tahunan (tahun lalu) terlambat setelah 31 Maret tahun berjalan.
 * - PPID yang dicek per tahun hanya kategori laporan tahunan (lihat KATEGORI_PPID_TAHUNAN).
 *
 * Tingkat: 'tinggi' (wajib/terlambat), 'sedang' (perlu dilengkapi), 'rendah' (kerapian data).
 * Kunci menu: dipakai untuk badge di sidebar (informasi, artikel, layanan, aduan, produkhukum).
 */
class PengingatData
{
    /** Kategori PPID "Informasi Berkala" yang wajib diunggah setiap tahun (berdasarkan slug). */
    public const KATEGORI_PPID_TAHUNAN = [
        'ringkasan-program-dan-kegiatan-yang-sedang-dijalankan',
        'ringkasan-laporan-keuangan',
        'informasi-pengadaan-barang-dan-jasa',
        'ringkasan-informasi-tentang-kinerja',
        'ringkasan-laporan-akses-informasi-public',
    ];

    /** Artikel dianggap "lama tidak diperbarui" setelah sekian hari. */
    public const BATAS_HARI_ARTIKEL = 30;

    private static ?array $cache = null;

    private Carbon $hariIni;
    private int $tahun;

    public function __construct(?Carbon $hariIni = null)
    {
        $this->hariIni = ($hariIni ?? Carbon::now())->copy()->startOfDay();
        $this->tahun = (int) $this->hariIni->format('Y');
    }

    /** Semua pengingat, diurutkan dari tingkat paling tinggi. */
    public function semua(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $daftar = [];
        foreach (['cekSkm', 'cekSkAduan', 'cekRekapAduan', 'cekPpidTahunan', 'cekTahunTidakWajar', 'cekArtikel', 'cekDataUji'] as $cek) {
            try {
                $daftar = array_merge($daftar, $this->{$cek}());
            } catch (\Throwable $e) {
                report($e); // satu pengecekan gagal tidak boleh merusak dashboard
            }
        }

        $urutan = ['tinggi' => 0, 'sedang' => 1, 'rendah' => 2];
        usort($daftar, fn($a, $b) => $urutan[$a['tingkat']] <=> $urutan[$b['tingkat']]);

        return self::$cache = $daftar;
    }

    /** Jumlah pengingat per menu sidebar, mis. ['aduan' => 3, 'layanan' => 2]. */
    public function perMenu(): array
    {
        $hasil = [];
        foreach ($this->semua() as $p) {
            $hasil[$p['menu']] = ($hasil[$p['menu']] ?? 0) + 1;
        }
        return $hasil;
    }

    /** Daftar pengingat khusus untuk menu tertentu. */
    public function untukMenu(string $menu): array
    {
        return array_values(array_filter($this->semua(), fn($p) => $p['menu'] === $menu));
    }

    // ---------------------------------------------------------------------
    // Aturan
    // ---------------------------------------------------------------------

    /** Survei Kepuasan Masyarakat: per triwulan. */
    private function cekSkm(): array
    {
        $hasil = [];
        $url = route('customize.layanan') . '#skm';
        $rows = PublicService::whereIn('year', [$this->tahun, $this->tahun - 1])->get()->keyBy(fn($r) => (int) $r->year);

        foreach ([$this->tahun, $this->tahun - 1] as $th) {
            $row = $rows->get($th);
            $jatuhTempo = $this->triwulanJatuhTempo($th);

            if (!$row) {
                if (count($jatuhTempo) || $th < $this->tahun) {
                    $hasil[] = $this->buat('tinggi', 'layanan', "Survei Kepuasan Masyarakat {$th} belum dibuat",
                        'Tambahkan tahun ' . $th . ' lalu unggah hasil SKM per triwulan.', $url, 'Tambah tahun');
                }
                continue;
            }

            $kosong = [];
            foreach ($jatuhTempo as $q) {
                if (empty($row->{'quarter_' . $q})) $kosong[] = $q;
            }
            if ($kosong) {
                $hasil[] = $this->buat($th === $this->tahun ? 'tinggi' : 'sedang', 'layanan',
                    "SKM {$th}: Triwulan " . $this->gabung($kosong) . ' belum diunggah',
                    'Batas unggah 1 bulan setelah triwulan berakhir.', $url, 'Unggah SKM');
            }
        }
        return $hasil;
    }

    /** SK Pengelola Aduan: dokumen per tahun + tahun dobel. */
    private function cekSkAduan(): array
    {
        $hasil = [];
        $url = route('customize.aduan') . '#pengelola-aduan';
        $rows = Complaint::orderBy('year')->get();

        foreach ($rows->groupBy(fn($r) => (int) $r->year)->filter(fn($g) => $g->count() > 1) as $th => $g) {
            $hasil[] = $this->buat('sedang', 'aduan', "SK Pengelola Aduan {$th} tercatat {$g->count()}×",
                'Hapus baris yang kosong/dobel agar tidak tampil ganda di website.', $url, 'Rapikan');
        }

        foreach ([$this->tahun, $this->tahun - 1] as $th) {
            $milikTahun = $rows->filter(fn($r) => (int) $r->year === $th);
            $adaFile = $milikTahun->contains(fn($r) => $r->quarter_1 || $r->quarter_2 || $r->quarter_3 || $r->quarter_4);
            if ($adaFile) continue;

            $tingkat = ($th < $this->tahun || $this->lewatMaret()) ? 'tinggi' : 'sedang';
            $hasil[] = $this->buat($tingkat, 'aduan', "SK Pengelola Aduan {$th} belum diunggah",
                $milikTahun->isEmpty() ? "Tahun {$th} belum ditambahkan." : 'Tahun sudah ada, tetapi dokumennya kosong.',
                $url, 'Unggah SK');
        }
        return $hasil;
    }

    /** Rekap / grafik aduan per tahun. */
    private function cekRekapAduan(): array
    {
        $hasil = [];
        $url = route('customize.aduan') . '#grafik';
        $rows = ComplaintCalculation::all();

        $th = $this->tahun - 1;
        if (!$rows->contains(fn($r) => (int) $r->year === $th)) {
            $terakhir = $rows->max(fn($r) => (int) $r->year);
            $hilang = $terakhir ? range(max($terakhir + 1, $th), $th) : [$th];
            $hasil[] = $this->buat($this->lewatMaret() ? 'tinggi' : 'sedang', 'aduan',
                'Rekap aduan ' . $this->gabung($hilang) . ' belum diisi',
                $terakhir ? "Data rekap terakhir tahun {$terakhir}." : 'Belum ada data rekap aduan.', $url, 'Isi rekap');
        }

        return $hasil;
    }

    /** PPID Informasi Berkala yang bersifat laporan tahunan (digabung per tahun, dengan rincian per kategori). */
    private function cekPpidTahunan(): array
    {
        $hasil = [];
        $thLalu = $this->tahun - 1;
        $kurangLalu = [];
        $kosongIni = [];
        $totalKurang = 0;

        foreach (Category::whereIn('slug', self::KATEGORI_PPID_TAHUNAN)->get() as $kat) {
            $sub = InformationCategory::where('category_id', $kat->id)->pluck('id');
            if ($sub->isEmpty()) continue;
            $url = route('admin.information.periodic', $kat->slug);
            $nama = $this->singkat($kat->name);

            // Tahun lalu: setiap sub-dokumen wajib ada
            $terisi = InformationDetail::whereIn('information_category_id', $sub)->where('year', $thLalu)
                ->distinct()->count('information_category_id');
            $kurang = $sub->count() - $terisi;
            if ($kurang > 0) {
                $totalKurang += $kurang;
                $kurangLalu[] = ['label' => "{$nama} — {$kurang} dari {$sub->count()} dokumen", 'url' => $url];
            }

            // Tahun berjalan: cukup diingatkan bila belum ada satu pun dokumen
            if (!InformationDetail::whereIn('information_category_id', $sub)->where('year', $this->tahun)->exists()) {
                $kosongIni[] = ['label' => $nama, 'url' => $url];
            }
        }

        if ($kurangLalu) {
            $hasil[] = $this->buat($this->lewatMaret() ? 'tinggi' : 'sedang', 'informasi',
                "PPID {$thLalu}: {$totalKurang} dokumen laporan tahunan belum diunggah",
                'Laporan tahunan sebaiknya lengkap paling lambat 31 Maret tahun berikutnya.',
                $kurangLalu[0]['url'], 'Unggah dokumen', $kurangLalu);
        }
        if ($kosongIni) {
            $hasil[] = $this->buat('rendah', 'informasi',
                "PPID {$this->tahun}: " . count($kosongIni) . ' kategori laporan belum ada dokumennya',
                'Belum ada dokumen untuk tahun berjalan pada kategori berikut.',
                $kosongIni[0]['url'], 'Lihat', $kosongIni);
        }
        return $hasil;
    }

    /** Dokumen PPID bertahun di masa depan (kemungkinan salah ketik). */
    private function cekTahunTidakWajar(): array
    {
        $rows = InformationDetail::get(['year'])
            ->filter(fn($r) => preg_match('/^\d{4}$/', (string) $r->year) && (int) $r->year > $this->tahun);
        if ($rows->isEmpty()) return [];

        $tahun = $rows->pluck('year')->unique()->sort()->values()->all();
        return [$this->buat('sedang', 'informasi', "{$rows->count()} dokumen PPID bertahun " . $this->gabung($tahun),
            'Tahun melebihi tahun berjalan — kemungkinan salah ketik.', route('admin.information.index'), 'Periksa')];
    }

    /** Artikel/berita tidak diperbarui. */
    private function cekArtikel(): array
    {
        $terakhir = Article::max('date');
        if (!$terakhir) {
            return [$this->buat('sedang', 'artikel', 'Belum ada artikel', 'Tambahkan berita pertama.', route('admin.article.form'), 'Tambah artikel')];
        }
        $hari = Carbon::parse($terakhir)->startOfDay()->diffInDays($this->hariIni, false);
        if ($hari <= self::BATAS_HARI_ARTIKEL) return [];

        return [$this->buat('sedang', 'artikel', "Belum ada artikel baru selama {$hari} hari",
            'Berita terakhir bertanggal ' . Carbon::parse($terakhir)->translatedFormat('d F Y') . '.',
            route('admin.article.form'), 'Tulis artikel')];
    }

    /** Data yang tampak seperti uji coba (judul angka saja, tautan palsu, dll.). */
    private function cekDataUji(): array
    {
        $hasil = [];
        $polaJudul = fn($t) => is_string($t) && (preg_match('/^\s*[0-9\W_]+\s*$/u', $t) || preg_match('/^(asd|test|tes|coba|sfsdf|qwe|abc)\w*$/i', trim($t)));
        $polaUrl = function ($u) {
            if (!is_string($u) || !preg_match('#^https?://#i', $u)) return false;
            $host = strtolower((string) parse_url($u, PHP_URL_HOST));
            return $host === '' || preg_match('/(^|\.)(test|example|abc|localhost)\./', $host . '.')
                || !preg_match('/\.[a-z]{2,}$/', $host);
        };

        $cek = [
            ['menu' => 'informasi', 'label' => 'Sub-kategori PPID', 'url' => route('admin.information.index'),
                'n' => InformationCategory::all(['name'])->filter(fn($r) => $polaJudul($r->name))->count()],
            ['menu' => 'informasi', 'label' => 'Tautan dokumen PPID', 'url' => route('admin.information.index'),
                'n' => InformationDetail::where('type', 0)->get(['target'])->filter(fn($r) => $polaUrl($r->target))->count()],
            ['menu' => 'artikel', 'label' => 'Judul artikel', 'url' => route('admin.article'),
                'n' => Article::all(['title'])->filter(fn($r) => $polaJudul($r->title))->count()],
            ['menu' => 'layanan', 'label' => 'Tautan layanan', 'url' => route('customize.layanan'),
                'n' => DB::table('services')->get(['url'])->filter(fn($r) => $polaUrl($r->url))->count()],
            ['menu' => 'produkhukum', 'label' => 'Produk hukum', 'url' => route('customize.produkhukum'),
                'n' => DB::table('region_law_products')->get(['name', 'link'])->merge(DB::table('mayor_law_products')->get(['name', 'link']))
                    ->filter(fn($r) => $polaJudul($r->name) || $polaUrl($r->link))->count()],
        ];

        foreach ($cek as $c) {
            if ($c['n'] > 0) {
                $hasil[] = $this->buat('rendah', $c['menu'], "{$c['label']}: {$c['n']} data tampak seperti uji coba",
                    'Mis. isi berupa angka acak atau tautan tidak valid — hapus atau perbaiki.', $c['url'], 'Periksa');
            }
        }
        return $hasil;
    }

    // ---------------------------------------------------------------------
    // Bantuan
    // ---------------------------------------------------------------------

    /** Triwulan pada tahun $th yang sudah melewati batas unggah (akhir triwulan + 1 bulan). */
    private function triwulanJatuhTempo(int $th): array
    {
        $hasil = [];
        foreach ([1, 2, 3, 4] as $q) {
            $batas = Carbon::create($th, $q * 3, 1)->endOfMonth()->addMonthNoOverflow()->endOfDay();
            if ($this->hariIni->gt($batas)) $hasil[] = $q;
        }
        return $hasil;
    }

    private function lewatMaret(): bool
    {
        return $this->hariIni->gt(Carbon::create($this->tahun, 3, 31)->endOfDay());
    }

    private function gabung(array $x): string
    {
        $x = array_values($x);
        if (count($x) <= 1) return (string) ($x[0] ?? '');
        return implode(', ', array_slice($x, 0, -1)) . ' & ' . end($x);
    }

    private function singkat(string $nama): string
    {
        $peta = [
            'ringkasan-program' => 'Program & Kegiatan',
            'laporan keuangan' => 'Laporan Keuangan',
            'pengadaan' => 'Pengadaan Barang/Jasa',
            'kinerja' => 'Ringkasan Kinerja',
            'akses informasi' => 'Laporan Akses Informasi',
        ];
        foreach ($peta as $kunci => $label) {
            if (stripos($nama, $kunci) !== false || stripos(str_replace(' ', '-', $nama), $kunci) !== false) return $label;
        }
        return $nama;
    }

    private function buat(string $tingkat, string $menu, string $judul, string $detail, string $url, string $aksi, array $rincian = []): array
    {
        return compact('tingkat', 'menu', 'judul', 'detail', 'url', 'aksi', 'rincian');
    }
}
