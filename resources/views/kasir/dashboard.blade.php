@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Kasir</h1>
            <p class="text-sm text-gray-500 mt-1">
                Selamat datang, {{ Auth::user()->nama }}. Kelola pesanan pelanggan di sini.
            </p>
        </div>

        <a href="#"
            class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#F47B20] text-white rounded-lg font-semibold hover:bg-orange-600 transition">
            <span class="text-xl">+</span>
            Buat Pesanan
        </a>
    </div>

    {{-- Ringkasan Informasi --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        {{-- Menu Aktif --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Menu Aktif</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-gray-400 mt-2">Menu tersedia untuk dipesan</p>
                </div>
            </div>
        </div>

        {{-- Total Pesanan Hari Ini --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pesanan Hari Ini</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-gray-400 mt-2">Pesanan yang masuk hari ini</p>
                </div>
            </div>
        </div>

        {{-- Pesanan Dibatalkan --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pesanan Dibatalkan</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">0</h2>
                    <p class="text-xs text-gray-400 mt-2">Pesanan yang dibatalkan hari ini</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Pesanan Terbaru --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">Daftar Pesanan Terbaru</h2>
            <p class="text-sm text-gray-500 mt-1">
                Pantau pesanan pelanggan yang masuk.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kode Pesanan</th>
                        <th class="px-5 py-4 font-semibold">Meja</th>
                        <th class="px-5 py-4 font-semibold">Waktu</th>
                        <th class="px-5 py-4 font-semibold">Total</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                            Belum ada pesanan.
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection