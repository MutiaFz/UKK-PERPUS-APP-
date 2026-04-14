<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $data = array(
            'title'         => 'Kategori Buku',
            'menuKategori' => 'active',
        );
        
        $kategoris = Kategori::all();
        return view('admin/kategori/index',$data)->with('kategori', $kategoris);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori|max:255',
            'deskripsi'     => 'nullable'
        ], [
            'nama_kategori.required' => 'Nama kategori tidak boleh kosong.',
            'nama_kategori.unique'   => 'Nama kategori ini sudah ada, silakan ganti yang lain.',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi'     => $request->deskripsi
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $kategoris = Kategori::findOrFail($id);
        return view('admin.kategori.show', compact('kategoris'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {
        $kategoris = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:25|min:5',
            'description' => 'nullable|string',
        ]);

        $kategoris = Kategori::findOrFail($id);
        $kategoris->update($validatedData);
        return redirect()->route('kategori.index')->with('success', 'Kategori Berhasil Di Update.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $kategoris = Kategori::findOrFail($id);
        $kategoris->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori Berhasil Di Hapus ');
    }
}