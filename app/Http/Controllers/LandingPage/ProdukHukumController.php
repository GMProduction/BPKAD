<?php


namespace App\Http\Controllers\LandingPage;

use App\Http\Controllers\Controller;
use App\Models\MayorLawProduct;
use App\Models\RegionLawProduct;
use Illuminate\Contracts\View\View;

class ProdukHukumController extends Controller
{
    public function regionPage(): View
    {
        $regions = RegionLawProduct::orderBy('created_at', 'DESC')->get();
        return view('produkhukumperda', compact('regions'));
    }

    public function mayorPage(): View
    {
        $mayors = MayorLawProduct::orderBy('created_at', 'DESC')->get();
        return view('produkhukumperwali', compact('mayors'));
    }
}
