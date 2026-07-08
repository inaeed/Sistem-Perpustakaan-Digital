<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Peminjaman;

class LandingController extends Controller
{
public function index()
    {
        // 1. Menghitung data statistik asli dari database
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'anggota')->count(); // Menghitung khusus anggota
        $totalKategori = Kategori::count();

        // 2. Mengambil 4 buku terbaru untuk kartu dekoratif di Hero Section
        $heroBooks = Buku::with('kategori')->latest('id_buku')->take(4)->get();

        // 3. Mengambil 6 buku terbaru untuk katalog showcase
        $koleksiBuku = Buku::with('kategori')->latest('id_buku')->take(6)->get();

        return view('index', compact(
            'totalBuku', 
            'totalUser', 
            'totalKategori', 
            'heroBooks', 
            'koleksiBuku'
        ));
    }
}