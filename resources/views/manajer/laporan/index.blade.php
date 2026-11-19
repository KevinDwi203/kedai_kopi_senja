@extends('layouts.app')

@section('title', 'Laporan Manajer')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Laporan & Analisis Kafe</h1>
        <p class="text-sm text-gray-500 mt-1">Rekap penjualan, pemantauan stok menipis, dan analisis margin keuntungan menu.</p>
    </div>

    <!-- Filter Tanggal Penjualan -->
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
        <form method="GET" action="{{ route('manajer.laporan.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ $dariTanggal }}" class="rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ $sampaiTanggal }}" class="rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">
            </div>
            <button type="submit" class="bg-[#F47B20] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition">
                Filter Laporan
            </button>
        </form>
    </div>

    <!-- Laporan Penjualan per Menu -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Laporan Penjualan per Menu</h2>
            <p class="text-xs text-gray-500">Periode: {{ $dariTanggal }} sampai {{ $sampaiTanggal }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama Menu</th>
                        <th class="px-6 py-3 font-medium">Total Terjual (Porsi)</th>
                        <th class="px-6 py-3 font-medium">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    
                    @forelse($laporanPenjualan as $lap)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium text-gray-800">{{ $lap->nama_menu }}</td>
                        <td class="px-6 py-3">{{ $lap->total_terjual }} porsi</td>
                        <td class="px-6 py-3 font-semibold text-green-600">Rp {{ number_format($lap->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-gray-400">Tidak ada data penjualan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Daftar Bahan Menipis -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-red-50/50">
                <h2 class="font-semibold text-red-800">Peringatan Bahan Menipis</h2>
                <p class="text-xs text-red-500">Bahan dengan stok di bawah atau sama dengan batas minimum</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Bahan</th>
                            <th class="px-4 py-3 font-medium">Sisa Stok</th>
                            <th class="px-4 py-3 font-medium">Batas Min</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($bahanMenipis as $bm)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $bm->nama }}</td>
                            <td class="px-4 py-3 font-bold text-red-600">{{ $bm->stok }} {{ $bm->satuan_dasar }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $bm->batas_minimum }} {{ $bm->satuan_dasar }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-400">Semua stok bahan dalam kondisi aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 3. Analisis HPP dan Margin Keuntungan per Menu (Butir 8 & 9: Margin = Harga Jual - HPP) --}}
        <!-- 3. HPP dan Margin per Menu -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Analisis HPP dan Margin Menu</h2>
                <p class="text-xs text-gray-500">Perhitungan harga pokok dan selisih keuntungan</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Menu</th>
                            <th class="px-4 py-3 font-medium">Harga Jual</th>
                            <th class="px-4 py-3 font-medium">HPP</th>
                            <th class="px-4 py-3 font-medium">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($menuMargins as $mm)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $mm['nama_menu'] }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($mm['harga_jual'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-gray-500">Rp {{ number_format($mm['hpp'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-semibold text-blue-600">Rp {{ number_format($mm['margin'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection