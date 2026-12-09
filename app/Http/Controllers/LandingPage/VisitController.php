<?php

namespace App\Http\Controllers\LandingPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Visit;
use Carbon\Carbon;

class VisitController extends Controller
{
    public function store(Request $request)
    {
        $ip = $request->ip();

        // Cek apakah IP hari ini sudah tercatat (tabel visits tidak punya kolom visit_date)
        $existingVisit = Visit::where('ip_address', $ip)
            ->whereDate('created_at', Carbon::today())
            ->exists();

        if (!$existingVisit) {
            Visit::create([
                'page' => '/track-visit',
                'ip_address' => $ip,
            ]);
        }

        return response()->json(['message' => 'Visit recorded.']);
    }
}
