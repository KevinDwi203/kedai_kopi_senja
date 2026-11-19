@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Daftar Menu</h1>
        <p class="text-sm text-gray-500 mt-1">
            Informasi menu dan harga jual Kedai Kopi Senja
        </p>
    </div>

    {{-- Form Filter Pencarian Nama Menu dan Kategori --}} 
    <div class="bg-white rounded-xl border border-gray-200 p-4">

        <form action="{{ route('kasir.menu.index') }}" method="GET"
            class="flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama menu..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2"
            >

            <select name="kategori" class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">Semua Kategori</option>
                <option value="minuman" {{ request('kategori') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="makanan" {{ request('kategori') == 'makanan' ? 'selected' : '' }}>Makanan</option>
            </select>

            <button type="submit"
                class="bg-[#F47B20] text-white px-5 py-2 rounded-lg hover:bg-orange-600">
                Cari
            </button>

            <a href="{{ route('kasir.menu.index') }}"
                class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg text-center hover:bg-gray-200">
                Reset
            </a>

        </form>

    </div>

    {{-- Tabel Daftar Menu --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-5 text-left">No</th>
                        <th class="py-3 px-5 text-left">Nama Menu</th>
                        <th class="py-3 px-5 text-left">Kategori</th>
                        <th class="py-3 px-5 text-left">Harga Jual</th>
                        <th class="py-3 px-5 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Looping daftar menu kasir --}}
                    @forelse ($menu as $item)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-5">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-3 px-5 font-medium text-gray-800">
                                {{ $item->nama }}
                            </td>
                            <td class="py-3 px-5">
                                {{ ucfirst(str_replace('-', ' ', $item->kategori)) }}
                            </td>
                            <td class="py-3 px-5">
                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            </td>

                            
                            <td class="py-3 px-5">
                                @if ($item->bisa_dipesan)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">
                                Menu tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection