<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
         $data = array(
            'title'         => 'Data Buku',
            'menuDataBuku'  => 'active',
        );

        $bukus = Buku::with('kategori')->get();
        return view('admin.buku.index',$data)->with('bukus', $bukus);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        $kategoris = Kategori::all();
        return view('admin.buku.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'tahun_terbit'  => 'nullable|date',
            'isbn'          => 'required|string|unique:bukus,isbn|max:255',
            'deskripsi'     => 'nullable|string',
            'stok'          => 'nullable|integer|min:0',
            'cover_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori_id'   => 'required|exists:kategoris,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            Buku::create($validated);

            return redirect()->route('buku.index')->with('success', 'Buku Berhasil Di Tambahkan');
        } catch (\Exception $e) {
            Log::error('Gagal Menambahkan Buku: ' . $e->getMessage());
            return redirect()->route('buku.create')->with('error', 'Gagal Menambahkan Buku. Silakan Coba Lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $bukus = Buku::findOrFail($id);
        return view('admin.buku.show', compact('bukus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) {
        $buku = Buku::findOrFail($id); 
        $kategoris = Kategori::all();
        
        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'tahun_terbit'  => 'nullable|date',
            'isbn'          => 'required|string|max:255|unique:bukus,isbn,' . $buku->id,
            'deskripsi'     => 'nullable|string',
            'stok'          => 'nullable|integer|min:0',
            'cover_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori_id'   => 'required|exists:kategoris,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                if ($buku->cover_image) {
                    Storage::disk('public')->delete($buku->cover_image);
                }
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            $buku->update($validated);
            return redirect()->route('buku.index')->with('success', 'Buku Berhasil Di Update');

        } catch (\Exception $e) {
            Log::error('Gagal Untuk update buku: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal Memperbarui Buku.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $bukus) {
        try {
            if ($bukus->cover_image) {
                Storage::disk('public')->delete($bukus->cover_image);
            }

            $bukus->delete();

            return redirect()->route('buku.index')->with('success', 'Buku Berhasil Di Hapus');
        } catch (\Exception $e) {
            Log::error('Gagal Mengapus buku: ' . $e->getMessage());
            return redirect()->route('buku.index')->with('error', 'Gagal Menghapus Buku. Silakan Coba Lagi.');
        }
    }
}