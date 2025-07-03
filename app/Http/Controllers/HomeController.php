<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\StockAdjustment;
use App\Models\StockOpname;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
{
    $totalInventaris = Barang::count();
    $totalPenyesuaian = StockAdjustment::count();
    $totalOpname = StockOpname::count();
    $stockOpnames = StockOpname::with('details')->latest()->take(5)->get();

    return view('home', compact(
        'totalInventaris',
        'totalPenyesuaian',
        'totalOpname',
        'stockOpnames'
    ));
}
}
