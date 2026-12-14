<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Perabot;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $perabots = Perabot::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_perabot', 'like', "%{$q}%")
                        ->orWhere('bahan', 'like', "%{$q}%");
                });
            })
            ->latest('id_perabot')
            ->paginate(8)
            ->withQueryString();

        $totalPerabot = Perabot::count();
        $totalBahan   = Perabot::distinct()->count('bahan');
        $hargaMulai   = Perabot::min('harga') ?? 0;
        $about        = About::current();

        return view('home', compact(
            'perabots',
            'q',
            'totalPerabot',
            'totalBahan',
            'hargaMulai',
            'about'
        ));
    }
}
