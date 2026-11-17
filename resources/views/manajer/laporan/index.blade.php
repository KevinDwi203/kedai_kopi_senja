@extends('layouts.app')

@section('title', 'Laporan Penjualan & Stok')

@section('content')

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 whitespace-nowrap">Laporan</h1>
            <p class="text-sm text-gray-500 mt-1 whitespace-nowrap">
                Ringkasan penjualan, HPP, dan penggunaan stok bahan
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <input type="date" class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700">
            <span class="text-gray-400">s/d</span>
            <input type="date" class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700">
            <button type="button" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300 text-sm font-medium">
                Filter
            </button>
            <button type="button" class="bg-gray-800 text-white py-2 px-4 rounded-lg hover:bg-gray-900 transition duration-300 text-sm font-medium">
                Cetak / Export
            </button>
        </div>
    </div>

    {{-- Ringkasan Kartu Metrik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">Rp 1.450.000</p>
        </div>
        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">58 Pesanan</p>
        </div>
        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Estimasi Laba Kotor</p>
            <p class="text-2xl font-bold text-green-600 mt-1">Rp 920.000</p>
        </div>
    </div>

    {{-- Tabel Riwayat Laporan Transaksi --}}
    <div class="flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Tanggal</th>
                        <th class="py-3 px-4 text-left">Kode Transaksi</th>
                        <th class="py-3 px-4 text-left">Kasir</th>
                        <th class="py-3 px-4 text-left">Item Terjual</th>
                        <th class="py-3 px-4 text-left">Total HPP</th>
                        <th class="py-3 px-4 text-left">Total Bayar</th>
                        <th class="py-3 px-4 text-left">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-600">16 Nov 2026, 14:20</td>
                        <td class="py-3 px-4 font-medium text-gray-800">TRX-20261116-001</td>
                        <td class="py-3 px-4">Rina</td>
                        <td class="py-3 px-4">2x Caffe Latte</td>
                        <td class="py-3 px-4">Rp 17.000</td>
                        <td class="py-3 px-4 font-medium">Rp 50.000</td>
                        <td class="py-3 px-4 text-green-600 font-medium">Rp 33.000</td>
                    </tr>
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-600">16 Nov 2026, 15:05</td>
                        <td class="py-3 px-4 font-medium text-gray-800">TRX-20261116-002</td>
                        <td class="py-3 px-4">Rina</td>
                        <td class="py-3 px-4">1x Matcha Latte</td>
                        <td class="py-3 px-4">Rp 11.000</td>
                        <td class="py-3 px-4 font-medium">Rp 28.000</td>
                        <td class="py-3 px-4 text-green-600 font-medium">Rp 17.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection