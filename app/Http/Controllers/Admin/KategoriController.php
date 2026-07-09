<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use App\Models\Buku;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Mulai query dari model Kategori
        $query = Kategori::query()->orderBy('id_kategori', 'DESC');

        // 2. Jika ada kata kunci pencarian, jalankan filter
        if ($request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        // 3. Ambil datanya
        $data = $query->paginate(15)->withQueryString();

        return view('admin.kategori', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Kategori $kategori, Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        Kategori::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKategoriRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $kategori = Kategori::find($request->id_kategori);

        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $data = [
            'nama_kategori' => $request->nama_kategori
        ];

        $kategori->update($data);

        return redirect()->route('admin.kategori')
            ->with('success', 'Kategori berhasil diedit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $id = $request->id_kategori;
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect()->route('admin.kategori')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
