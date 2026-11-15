@extends('layouts.app')

@section('title', 'Dashboard Manajer')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Manajer</h1>
        <p class="text-sm text-gray-500 mt-1">
            Ringkasan pengelolaan Kedai Kopi Senja
        </p>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        {{-- Menu Aktif --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Menu Aktif</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-green-600 mt-2">Menu tersedia</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Menu Tidak Aktif --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Menu Tidak Aktif</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-red-500 mt-2">Menu dinonaktifkan</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Bahan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Stok Bahan</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-orange-500 mt-2">Total bahan terdaftar</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Riwayat Stok Masuk --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Riwayat Stok Masuk
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Daftar bahan yang baru saja ditambahkan
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Nama Bahan</th>
                        <th class="px-6 py-4 font-semibold">Jumlah Masuk</th>
                        <th class="px-6 py-4 font-semibold">Satuan</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-gray-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2v-4M16 3v4M8 3v4M4 11h16"/>
                                    </svg>
                                </div>

                                <p class="text-gray-500 font-medium">
                                    Belum ada riwayat stok masuk
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Riwayat akan ditampilkan setelah ada penambahan stok bahan.
                                </p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection