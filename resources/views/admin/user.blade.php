@extends('layout.master')

@section('title', 'User')
@section('content')

    <div class="flex-1 min-w-0 pt-14 lg:pt-8 bg-white rounded-xl border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-4 ">
            <div>
                <p class="text-sm font-semibold text-gray-800">Data User </p>
            </div>
            <div>
                <button data-modal-target="modal-user" data-modal-toggle="modal-user"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-medium shadow-lg shadow-blue-200 hover:scale-105 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>
                    Tambah User
                </button>
            </div>
        </div>
        <form method="GET" action="" class="w-full bg-white p-3 mb-4 md:p-4 rounded-lg border border    -gray-200">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-3">

                <div class="md:col-span-4">
                    <div
                        class="flex items-center bg-gray-50 border border-gray-300 rounded-md px-2 py-1.5 md:px-3 md:py-2 focus-within:ring-1 md:focus-within:ring-2 focus-within:ring-blue-400">

                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-gray-400 mr-2" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>

                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..."
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <select name="role"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-blue-400">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="anggota" {{ request('role') == 'anggota' ? 'selected' : '' }}>Anggota
                        </option>

                    </select>
                </div>

                <!-- 🔘 Button -->
                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full bg-blue-500 text-white px-3 py-1.5 md:px-4 md:py-2 rounded-md text-xs md:text-sm hover:bg-blue-600 transition">
                        Filter
                    </button>
                </div>

            </div>

        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2 pr-4">No</th>
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2 pr-4">Nama</th>
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2 pr-4 ">Email
                        </th>
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2 pr-4 ">Role
                        </th>
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2 hidden sm:table-cell">NIM</th>
                        <th class="text-left text-xs font-semibold text-gray-400 pb-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($user as $data)

                        <tr>
                            <td class="py-2.5 pr-4 text-gray-800 text-xs">{{ $loop->iteration }}</td>
                            <td class="py-2.5 pr-4 text-gray-500 text-xs ">{{ $data->nama }}</td>
                            <td class="py-2.5 pr-4 text-gray-500 text-xs ">{{ $data->email }}</td>
                            <td class="py-2.5 pr-4 text-gray-500 text-xs ">{{ $data->role }}</td>
                            <td class="py-2.5 pr-4 text-gray-500 text-xs hidden sm:table-cell">
                                {{ $data->nim != '' ? $data->nim : 'Tidak Ada NIM'  }}
                            </td>
                            <td class="py-2.5"><span data-modal-target="detail-user-{{ $data->nim }}" data-modal-toggle="detail-user-{{ $data->nim }}"
                                    class="
                                        inline-flex
                                        items-center
                                        gap-2
                                        px-3 py-1.5
                                        rounded-full
                                        bg-gradient-to-r
                                        from-blue-500
                                        to-cyan-500
                                        text-white
                                        text-xs
                                        font-medium
                                        cursor-pointer
                                        hover:shadow-lg
                                        hover:shadow-blue-300/30
                                        transition"">Details</span>
                            </td>


                        </tr>
                        <x-modal id="detail-user-{{ $data->nim }}" title="Detail User">
                            <x-forms.form-user  :action="route('edit.user')" :user="$data" />
                        </x-modal>
                    @endforeach



                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="modal-user" title="Tambah User">
        <x-forms.form-user :action="route('tambah.user')" />
    </x-modal>

    {{-- <x-modal id="detail-user" title="Detail User">
        <x-forms.form-user :dummy="1" />
    </x-modal> --}}

@endsection