<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\InformationDetail;
use App\Models\Visit;
use App\Services\PengingatData;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $hariIni = $now->copy()->startOfDay();

        // ---------- Kunjungan ----------
        $kunjunganHariIni = Visit::where('created_at', '>=', $hariIni)->count();
        $kunjunganKemarin = Visit::whereBetween('created_at', [$hariIni->copy()->subDay(), $hariIni])->count();
        $kunjunganBulanIni = Visit::where('created_at', '>=', $now->copy()->startOfMonth())->count();
        // pembanding: bulan lalu pada rentang tanggal yang sama (1 s.d. hari ini)
        $awalBulanLalu = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $akhirBandingan = $awalBulanLalu->copy()->addDays($now->day - 1)->endOfDay();
        $kunjunganBulanLalu = Visit::whereBetween('created_at', [$awalBulanLalu, $akhirBandingan])->count();

        // Grafik 30 hari
        $mulai = $hariIni->copy()->subDays(29);
        $perHari = Visit::where('created_at', '>=', $mulai)
            ->selectRaw('DATE(created_at) as tgl, COUNT(*) as jml')
            ->groupBy('tgl')->pluck('jml', 'tgl');
        $grafik = ['label' => [], 'data' => []];
        for ($d = $mulai->copy(); $d->lte($hariIni); $d->addDay()) {
            $grafik['label'][] = $d->translatedFormat('d M');
            $grafik['data'][] = (int) ($perHari[$d->toDateString()] ?? 0);
        }

        // Halaman paling sering dibuka (30 hari)
        $populer = Visit::where('created_at', '>=', $mulai)->whereNotNull('page')
            ->selectRaw('page, COUNT(*) as jml')->groupBy('page')->orderByDesc('jml')->limit(5)->get();

        // ---------- Konten ----------
        $tanggalArtikelTerakhir = Article::max('date');
        $artikel = [
            'total' => Article::count(),
            'terakhir' => $tanggalArtikelTerakhir ? Carbon::parse($tanggalArtikelTerakhir) : null,
            'hari' => $tanggalArtikelTerakhir ? Carbon::parse($tanggalArtikelTerakhir)->startOfDay()->diffInDays($hariIni) : null,
            'terbaru' => Article::orderByDesc('date')->orderByDesc('id')->limit(5)->get(['id', 'title', 'slug', 'date', 'cover']),
        ];
        $ppid = [
            'total' => InformationDetail::count(),
            'tahunIni' => InformationDetail::where('year', (string) $now->year)->count(),
        ];

        // ---------- Pengingat data ----------
        $pengingat = (new PengingatData())->semua();

        return view('admin.dashboard', [
            'kunjungan' => [
                'hariIni' => $kunjunganHariIni,
                'kemarin' => $kunjunganKemarin,
                'bulanIni' => $kunjunganBulanIni,
                'bulanLalu' => $kunjunganBulanLalu,
                'total' => Visit::count(),
            ],
            'grafik' => $grafik,
            'populer' => $populer,
            'artikel' => $artikel,
            'ppid' => $ppid,
            'pengingat' => $pengingat,
        ]);
    }
}
