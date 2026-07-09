<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        // 1. Sinkronisasi denda otomatis
        if (method_exists(Peminjaman::class, 'perbaruiDendaOtomatis')) {
            Peminjaman::perbaruiDendaOtomatis();
        }

        // 2. Metrik 4 Kartu Atas
        $totalBuku    = Buku::sum('stok');
        $totalAnggota = User::where('role', 'anggota')->count();
        $bukuDipinjam = DetailPeminjaman::where('status_item', 'dipinjam')->sum('jumlah');
        $telatKembali = Peminjaman::where('status', 'terlambat')->count();

        // 3. Data Grafik Batang Bulanan
        $peminjamanPerBulan = Peminjaman::selectRaw('MONTH(tanggal_pinjam) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_pinjam', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        $dataBar = array_map(fn($i) => $peminjamanPerBulan[$i] ?? 0, range(1, 12));

        // 4. Data Grafik Donat (Kategori JOIN)
        $genreData = Buku::select('tb_kategori.nama_kategori', DB::raw('COUNT(tb_buku.id_buku) as total'))
            ->join('tb_kategori', 'tb_buku.id_kategori', '=', 'tb_kategori.id_kategori')
            ->groupBy('tb_kategori.nama_kategori')
            ->get();

        $totalSemua = $genreData->sum('total') ?: 1;

        $genreList = $genreData->map(fn($item) => [
            'label'  => $item->nama_kategori ?: 'Lainnya',
            'count'  => (int) $item->total,
            'persen' => round(($item->total / $totalSemua) * 100)
        ]);

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'bukuDipinjam',
            'telatKembali',
            'dataBar',
            'genreList'
        ));
    }

    /**
     * Daftar User
     */
    public function index(Request $request)
{
    // Mulai query
    $query = User::query()->orderBy('id', 'DESC');

    // 1. Filter Pencarian Nama atau Email
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // 2. Filter Role
    if ($request->filled('role')) {
        $query->where('role', $request->role);
    }

    // Ambil data (gunakan get atau paginate jika datanya banyak)
    $user = $query->paginate(15)->withQueryString();

    return view('admin.user', compact('user'));
}

    /**
     * Tambah User
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|max:255',
            'nim'      => 'required|max:255|unique:users,nim',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:3|max:55',
            'role'     => 'required',
            'address'  => 'required|max:255'
        ]);

        User::create([
            'nama'     => $request->nama,
            'nim'      => $request->nim,
            'address'  => $request->address,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()
            ->route('admin.user')
            ->with('success', 'Data user berhasil ditambahkan!');
    }

    /**
     * Detail User
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update User (Admin)
     */
    public function update(Request $request)
    {
        $user = User::findOrFail($request->id);

        $request->validate([
            'nama'    => 'required|max:255',
            'nim'     => [
                'required',
                'max:255',
                Rule::unique('users', 'nim')->ignore($user->id)
            ],

            'email'   => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'    => 'required',
            'address' => 'required|max:255'
        ]);

        $data = [
            'nama'    => $request->nama,
            'nim'     => $request->nim,
            'email'   => $request->email,
            'role'    => $request->role,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('admin.user')
            ->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Update Profil User Login
     */
    // public function updateProfil(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|max:255',
    //         'email' => 'required|email',
    //     ]);

    //     $user = auth()->user();

    //     $user->name = $request->nama;
    //     $user->nim = $request->nim;
    //     $user->address = $request->address;
    //     $user->email = $request->email;

    //     if ($request->filled('password')) {
    //         $user->password = Hash::make($request->password);
    //     }

    //     $user->save();

    //     return back()->with('success', 'Profil berhasil diperbarui');
    // }

    /**
     * Hapus User
     */
    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->delete();

        return redirect()
            ->route('admin.user')
            ->with('success', 'Data user berhasil dihapus!');
    }
}
