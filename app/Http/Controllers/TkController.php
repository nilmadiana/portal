<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class TkController extends Controller
{
    public function index(Request $request)
    {
        $query = Link::where('golongan', 'TK')->orderBy('urutan', 'asc');

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        $tks = $query->get();

        $madinCount = Link::where('golongan', 'TK')->where('jenis', 'MADIN')->count();
        $tkuCount = Link::where('golongan', 'TK')->where('jenis', 'TK UNGGULAN')->count();
    
        return view('tk', compact('tks', 'madinCount', 'tkuCount'));
    }
}
