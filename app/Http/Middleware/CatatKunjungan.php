<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;

/**
 * Mencatat kunjungan website: 1 kali per sesi pengunjung per hari,
 * di halaman publik mana pun pengunjung pertama kali masuk.
 */
class CatatKunjungan
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if ($this->perluDicatat($request, $response)) {
                $today = now()->toDateString();

                if ($request->session()->get('kunjungan_tercatat') !== $today) {
                    Visit::create([
                        'page' => '/' . ltrim($request->path(), '/'),
                        'ip_address' => $request->ip(),
                    ]);
                    $request->session()->put('kunjungan_tercatat', $today);
                }
            }
        } catch (\Throwable $e) {
            // Pencatatan kunjungan tidak boleh mengganggu tampilnya halaman
            report($e);
        }

        return $response;
    }

    private function perluDicatat(Request $request, $response): bool
    {
        if (!$request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        if (!$request->hasSession() || $response->getStatusCode() !== 200) {
            return false;
        }

        // Hanya respons halaman HTML (bukan endpoint JSON)
        $contentType = (string) $response->headers->get('Content-Type');
        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return false;
        }

        // Abaikan bot/crawler
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|curl|wget|python|headless/i', $ua)) {
            return false;
        }

        return true;
    }
}
