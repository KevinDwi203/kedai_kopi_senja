@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar Pesanan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola dan pantau seluruh transaksi pesanan.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif
        
        <a href="{{ route('kasir.pesanan.create') }}"
            class="bg-[#F47B20] text-white px-5 py-2.5 rounded-lg font-semibold text-sm hover:bg-orange-600 transition text-center">
            + Buat Pesanan
        </a>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Transaksi</p>

            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $pesanan->total() }}
            </h2>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-sm text-gray-500">Transaksi Ditampilkan</p>

            <h2 class="text-2xl font-bold text-[#F47B20] mt-2">
                {{ $pesanan->count() }}
            </h2>
        </div>

    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">

        <form action="{{ route('kasir.pesanan.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Cari Transaksi
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Contoh: KS-000001"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Pesanan
                    </label>

                    <select
                        name="status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                        <option value="">Semua Status</option>

                        @foreach ($daftarStatus as $status)
                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-4">

                <button
                    type="submit"
                    class="bg-[#F47B20] text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-orange-600 transition"
                >
                    Cari
                </button>

                <a
                    href="{{ route('kasir.pesanan.index') }}"
                    class="border border-gray-300 text-gray-600 px-5 py-2 rounded-lg text-sm font-semibold hover:bg-gray-50 transition"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">

            <h2 class="font-bold text-gray-800">
                Riwayat Transaksi
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar seluruh pesanan yang telah dibuat.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-600">

                    <tr>
                        <th class="px-5 py-4 text-left">No.</th>
                        <th class="px-5 py-4 text-left">Kode Pesanan</th>
                        <th class="px-5 py-4 text-left">Tanggal</th>
                        <th class="px-5 py-4 text-center">Meja</th>
                        <th class="px-5 py-4 text-left">Kasir</th>
                        <th class="px-5 py-4 text-right">Total</th>
                        <th class="px-5 py-4 text-center">Pembayaran</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pesanan as $index => $item)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $pesanan->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                KS-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->dibuatpada)->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="bg-orange-50 text-orange-700 px-3 py-1 rounded-full font-semibold">
                                    {{ $item->nomor_meja }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->user->nama ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-gray-800 whitespace-nowrap">
                                Rp {{ number_format($item->total, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="uppercase text-xs font-semibold text-gray-600">
                                    {{ $item->metode_bayar }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $item->status == 'baru'
                                        ? 'bg-blue-100 text-blue-700'
                                        : 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex flex-col items-center gap-2">
                                    <a href="{{ route('kasir.pesanan.struk', $item->id) }}" class="text-[#F47B20] font-semibold hover:text-orange-700">Detail</a>

                                    @if (in_array($item->status, ['baru', 'diproses']))
                                        <form action="{{ route('kasir.pesanan.status', $item->id) }}" method="POST" class="flex flex-col gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status" class="border border-gray-300 rounded-lg px-2 py-1.5 text-xs">
                                                @if ($item->status === 'baru')
                                                    <option value="diproses">Diproses</option>
                                                @endif

                                                @if ($item->status === 'diproses')
                                                    <option value="selesai">Selesai</option>
                                                @endif

                                                @if ($item->status === 'baru')
                                                    <option value="dibatalkan">Dibatalkan</option>
                                                @endif
                                            </select>

                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin mengubah status pesanan ini?')"
                                                class="bg-[#F47B20] text-white rounded-lg px-3 py-1.5 text-xs font-semibold hover:bg-orange-600">
                                                Ubah Status
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">
                                            Status final
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center">
                                <p class="text-gray-500 font-medium">Belum ada pesanan.</p>
                                <p class="text-sm text-gray-400 mt-1">Pesanan yang dibuat akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pesanan->hasPages())
            <div class="p-5 border-t border-gray-100">
                {{ $pesanan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection