@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">
            Ringkasan pengelolaan Kedai Kopi Senja
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500">Total Menu</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalMenu }}
            </h2>
            <p class="text-xs text-green-600 mt-2">Seluruh menu terdaftar</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500">Total Bahan</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalBahan }}
            </h2>
            <p class="text-xs text-blue-600 mt-2">Seluruh bahan terdaftar</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                Rp{{ number_format($penjualanHariIni, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-orange-500 mt-2">Total penjualan hari ini</p>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">
                Stok Bahan Menipis
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar bahan yang stoknya mencapai batas minimum
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">Nama Bahan</th>
                        <th class="px-6 py-4 font-semibold">Stok Tersisa</th>
                        <th class="px-6 py-4 font-semibold">Batas Minimum</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($bahanMenipis as $bahan)
                        <tr>
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $bahan->nama }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($bahan->stok, 3, ',', '.') }}
                                {{ $bahan->satuan_dasar }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($bahan->batas_minimum, 3, ',', '.') }}
                                {{ $bahan->satuan_dasar }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                    Stok Menipis
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-gray-500 font-medium">
                                    Tidak ada stok bahan yang menipis
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Semua stok bahan masih berada di atas batas minimum.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>
@endsection