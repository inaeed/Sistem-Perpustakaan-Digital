@props(['peminjaman' => null, 'users' => [], 'bukus' => []])

@php
    $isEdit = isset($peminjaman) && $peminjaman;

    $statusBadge = [
        'menunggu_konfirmasi' => 'bg-amber-50 text-amber-700 border-amber-200',
        'dipinjam' => 'bg-blue-50 text-blue-700 border-blue-200',
        'dikembalikan' => 'bg-green-50 text-green-700 border-green-200',
        'terlambat' => 'bg-red-50 text-red-700 border-red-200',
        'ditolak' => 'bg-red-100 text-slate-600 border-slate-200',
        'dibatalkan' => 'bg-slate-100 text-slate-600 border-slate-200',
    ];
@endphp

@if(!$isEdit)
    {{-- ==================================================================== --}}
    {{-- KAMAR 1: MODE TAMBAH BARU --}}
    {{-- ==================================================================== --}}
    <form method="POST" action="{{ route('admin.peminjaman.store') }}">
        @csrf

        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Anggota</label>
            <select name="user_id" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 text-xs focus:ring-2 focus:ring-blue-400 outline-none">
                <option value="" disabled selected>Pilih anggota...</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->nama ?? $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-xs outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-xs outline-none">
            </div>
        </div>

        <hr class="border-gray-100 my-3">
        <p class="text-xs font-semibold text-gray-700 mb-2">Buku yang Dipinjam</p>

        {{-- Hanya ada satu slot buku, tidak bisa tambah lagi --}}
        <div class="space-y-3">
            <div class="buku-item border border-gray-100 rounded-lg p-3 space-y-2 bg-gray-50">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Buku</label>
                    <select name="buku_id[]" class="bukuSelect w-full border border-gray-300 rounded-md px-3 py-2 text-xs" required></select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jumlah (Maksimal 3)</label>
                    <input type="number" name="jumlah[]" value="1" min="1" max="3"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-xs"
                        oninput="if(this.value > 3) this.value = 3; if(this.value < 1) this.value = 1;">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-2 mt-4 pt-3 border-t border-gray-100">
            <button type="button" data-modal-hide="crud-modal"
                class="px-4 py-2 text-xs rounded-md border text-gray-600 hover:bg-gray-50 transition">Batal</button>
            <button type="submit" class="px-4 py-2 text-xs rounded-md bg-blue-500 text-white hover:bg-blue-600 font-semibold shadow-sm transition">Simpan Peminjaman</button>
        </div>
    </form>

@else
    {{-- ==================================================================== --}}
    {{-- KAMAR 2: MODE DETAIL & EDIT ADMIN --}}
    {{-- ==================================================================== --}}
    <form id="form-edit-{{ $peminjaman->id_peminjaman }}" method="POST" action="{{ route('admin.peminjaman.update', $peminjaman->id_peminjaman) }}">
        @csrf
        @method('PUT')

        <div class="space-y-3 text-left">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Peminjam</label>
                <input type="text" value="{{ $peminjaman->user?->nama ?? $peminjaman->user?->name ?? 'User Terhapus' }}"
                    readonly class="w-full border border-gray-200 bg-gray-50 rounded-md px-3 py-2 text-xs text-gray-800 font-bold cursor-not-allowed">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" required
                        class="w-full border border-gray-300 bg-white rounded-md px-3 py-2 text-xs text-gray-800 font-mono outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Jatuh Tempo</label>
                    <input type="date" name="tanggal_jatuh_tempo" value="{{ $peminjaman->tanggal_jatuh_tempo }}" required
                        class="w-full border border-gray-300 bg-white rounded-md px-3 py-2 text-xs text-gray-800 font-mono outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 items-end bg-blue-50/60 p-3 rounded-xl border border-blue-100">
                <div>
                    <label class="block text-xs font-bold text-red-600 mb-1">Total Denda</label>
                    <input type="text" value="{{ number_format($peminjaman->hitungDenda(), 0, ',', '.') }}" readonly
                        class="w-full border border-red-200 bg-white rounded-md px-3 py-2 text-xs text-red-700 font-black">
                </div>
                <div>
                    <label class="block text-xs font-bold text-blue-800 mb-1">Ubah Status Transaksi</label>
                    <select name="status" class="w-full border border-blue-300 bg-white rounded-md px-3 py-2 text-xs font-bold text-blue-900 outline-none">
                        <option value="menunggu_konfirmasi" @selected($peminjaman->status == 'menunggu_konfirmasi')>Menunggu ACC</option>
                        <option value="dipinjam" @selected($peminjaman->status == 'dipinjam')>Dipinjam</option>
                        <option value="dikembalikan" @selected($peminjaman->status == 'dikembalikan')>Dikembalikan</option>
                        <option value="terlambat" @selected($peminjaman->status == 'terlambat')>Terlambat</option>
                        <option value="ditolak" @selected(in_array($peminjaman->status, ['ditolak', 'dibatalkan']))>Batalkan / Tolak</option>
                    </select>
                </div>
            </div>

                  <div class="max-h-48 overflow-y-auto pr-1">
                @foreach($peminjaman->detail as $item)
                        @php $itemBadge = $statusBadge[$item->status_item] ?? 'bg-gray-100 text-gray-500'; @endphp
                        <div class="flex items-center justify-between bg-white border border-gray-100 rounded-xl p-2.5 shadow-2xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('buku/' . ($item->buku?->foto ?? 'default.png')) }}"
                                    onerror="this.src='https://placehold.co/100x150?text=No+Cover';"
                                    class="w-9 h-12 object-cover rounded shadow-2xs border border-gray-100">
                                <div>
                                    <p class="text-xs font-bold text-gray-800 line-clamp-1">
                                        {{ $item->buku?->judul ?? 'Buku Terhapus' }}</p>

                                    {{-- <label class="block text-xs font-medium text-gray-600 mb-1">Jumlah</label>
                                    <input type="number" name="jumlah[]" value="1" min="1"
                                        class="input-jumlah w-full border border-gray-300 rounded-md px-3 py-2 text-xs"
                                        oninput="if(this.max && parseInt(this.value) > parseInt(this.max)) { this.value = this.max; }">
                                    --}}
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $itemBadge }}">
                                    @if($peminjaman->status == 'menunggu_konfirmasi')
                                        {{ str_replace('_', ' ', 'Menunggu Konfirmasi') }}

                                    @elseif($peminjaman->status == 'ditolak')
                                        {{ str_replace('_', ' ', 'TOLAK') }}

                                    @else

                                        {{ str_replace('_', ' ', $item->status_item) }}
                                    @endif
                                </span>
                                
                                @if($item->tanggal_kembali && $peminjaman->status != 'ditolak')
                                    <p class="text-[9px] text-gray-400 mt-1">Kembali:
                                        {{ date('d/m/y', strtotime($item->tanggal_kembali)) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
        </div>

            
              
    </form>

    <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100">
        <form action="{{ route('admin.peminjaman.destroy', $peminjaman->id_peminjaman) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 font-bold text-xs">Hapus Data</button>
        </form>

        <div class="flex items-center gap-2">
            <button type="button" data-modal-hide="detail-pinjam-{{ $peminjaman->id_peminjaman }}"
                class="px-4 py-2 text-xs rounded-md border text-gray-600 hover:bg-gray-50">Tutup</button>
            <button type="submit" form="form-edit-{{ $peminjaman->id_peminjaman }}"
                class="px-4 py-2 text-xs rounded-md bg-blue-600 text-white hover:bg-blue-700 font-semibold">Simpan</button>
        </div>
    </div>
        </div>

@endif