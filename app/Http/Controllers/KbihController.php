<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class KbihController extends Controller
{
    public function index(Request $request)
    {
        $query = Link::where('golongan', 'KBIH')->orderBy('urutan', 'asc');

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        $kbihs = $query->get();

        $kbihCount = Link::where('golongan', 'KBIH')->where('jenis', 'KBIH')->count();
    
        return view('kbih', compact('kbihs', 'kbihCount'));
    }
}
