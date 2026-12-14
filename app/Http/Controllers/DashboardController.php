<?php

namespace App\Http\Controllers;

use App\Models\Perabot;

class DashboardController extends Controller
{
    public function index()
    {
        $total     = Perabot::count();
        $rataHarga = (int) round(Perabot::avg('harga') ?? 0);
        $termahal  = Perabot::max('harga') ?? 0;
        $terbaru   = Perabot::latest('id_perabot')->take(5)->get();

        return view('admin.dashboard', compact('total', 'rataHarga', 'termahal', 'terbaru'));
    }
}
