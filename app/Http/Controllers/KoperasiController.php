<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class KoperasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Link::where('golongan', 'KOPERASI')->orderBy('urutan', 'asc');

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        $koperasis = $query->get();

        $umumCount = Link::where('golongan', 'KOPERASI')->where('jenis', 'UMUM')->count();
    
        return view('koperasi', compact('koperasis', 'umumCount'));
    }
}
