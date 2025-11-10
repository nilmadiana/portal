<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use Illuminate\Support\Facades\Storage;

class LinkController extends Controller
{
    public function index()
    {
        $lists = Link::orderBy('id', 'asc')->get();
        $jumlahStaima = Link::where('golongan', 'staima')->count();
        $jumlahPesma = Link::where('golongan', 'pesma')->count();
        $jumlahTk = Link::where('golongan', 'tk')->count();
        $jumlahKbih = Link::where('golongan', 'kbih')->count();
        $jumlahKoperasi = Link::where('golongan', 'koperasi')->count();
        return view('list', compact('lists','jumlahStaima', 'jumlahPesma', 'jumlahTk', 'jumlahKbih', 'jumlahKoperasi'));
    }

    public function create()
    {
        return view('user.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'golongan' => 'required',
            'urutan' => 'required|integer',
            'title' => 'required|string',
            'link' => 'required|url',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jenis' => 'required|string',
        ]);

        // Upload gambar
        $gambarPath = $request->file('gambar')->store('uploads', 'public');

        Link::create([
            'golongan' => $request->golongan,
            'urutan' => $request->urutan,
            'title' => $request->title,
            'link' => $request->link,
            'gambar' => $gambarPath,
            'jenis' => $request->jenis,
        ]);

        return redirect()->route('list')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $link = Link::findOrFail($id);
        return view('user.edit', compact('link'));
    }

    // Memperbarui data
    public function update(Request $request, $id)
    {
        $request->validate([
            'golongan' => 'required',
            'urutan' => 'required|integer',
            'title' => 'required|string',
            'link' => 'required|url',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jenis' => 'required|string',
        ]);

        $link = Link::findOrFail($id);
        $link->golongan = $request->golongan;
        $link->urutan = $request->urutan;
        $link->title = $request->title;
        $link->link = $request->link;
        $link->jenis = $request->jenis;

        // Jika ada file gambar baru diunggah
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($link->gambar) {
                Storage::delete('public/' . $link->gambar);
            }

            // Simpan gambar baru
            $gambarPath = $request->file('gambar')->store('uploads', 'public');
            $link->gambar = $gambarPath;
        }

        $link->save();

        return redirect()->route('list')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $link = Link::findOrFail($id);
        $link->delete();
        return redirect()->route('list')->with('success', 'Data berhasil dihapus!');
    }
}
