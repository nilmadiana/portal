<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;

class StaimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Link::where('golongan', 'STAIMA')->orderBy('urutan', 'asc');

        if ($request->has('jenis')) {
            $query->where('jenis', $request->jenis);
        }
    
        $staimas = $query->get();

        $dosenTendikCount = Link::where('golongan', 'STAIMA')->where('jenis', 'DOSEN & TENDIK')->count();
        $mahasiswaCount = Link::where('golongan', 'STAIMA')->where('jenis', 'MAHASISWA')->count();
        $umumCount = Link::where('golongan', 'STAIMA')->where('jenis', 'UMUM')->count();
        $pembayaranCount = Link::where('golongan', 'STAIMA')->where('jenis', 'PEMBAYARAN')->count();
    
        return view('staima', compact('staimas', 'dosenTendikCount', 'mahasiswaCount', 'umumCount', 'pembayaranCount'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
