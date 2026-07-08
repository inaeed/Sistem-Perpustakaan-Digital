<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.user');
    }
    public function index_anggota()
    {
        $totalBuku = Buku::count();
        $dipinjam = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->count();


        $riwayat = Peminjaman::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->count();
        return view('user.dashboard', compact('totalBuku', 'dipinjam', 'riwayat'));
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
     * Update profil user yang sedang login.
     */
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|email',
        ]);

        $user = Auth::user();

        $user->nama = $request->nama;
        $user->nim = $request->nim;
        $user->address = $request->address;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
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
