@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Kasir</h1>
        <p class="text-sm text-gray-500 mt-1">
            Selamat datang, {{ Auth::user()->nama }}. Kelola pesanan pelanggan di sini.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Pesanan Hari Ini</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalPesanan }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Seluruh pesanan yang masuk hari ini
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Total Penjualan Hari Ini</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                Rp{{ number_format($totalPenjualan, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Total pesanan selain yang dibatalkan
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <p class="text-sm text-gray-500">Pesanan Dibatalkan</p>
            <h2 class="text-3xl font-bold text-red-500 mt-2">
                {{ $pesananDibatalkan }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                Pesanan yang dibatalkan hari ini
            </p>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-800">
                Daftar Pesanan Terbaru
            </h2>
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

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-800">
                                KS-{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-5 py-4">
                                Meja {{ $pesanan->nomor_meja }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($pesanan->dibuatpada)->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 font-medium">
                                Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($pesanan->status == 'baru')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-600">
                                        Baru
                                    </span>
                                @elseif ($pesanan->status == 'diproses')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-600">
                                        Diproses
                                    </span>
                                @elseif ($pesanan->status == 'selesai')
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-600">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-600">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection