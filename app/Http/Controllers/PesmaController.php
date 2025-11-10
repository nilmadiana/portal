<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class PesmaController extends Controller
{
    public function index(Request $request)
    {
        $query = Link::where('golongan', 'PESMA')->orderBy('urutan', 'asc');

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        $pesmas = $query->get();

        $dirosahCount = Link::where('golongan', 'PESMA')->where('jenis', 'DIROSAH')->count();
        $alhikamCount = Link::where('golongan', 'PESMA')->where('jenis', 'ALHIKAM')->count();
    
        return view('pesma', compact('pesmas', 'dirosahCount', 'alhikamCount'));
    }
}
