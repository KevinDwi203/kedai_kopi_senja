@extends('layouts.app')

@section('title', 'Stok Bahan')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Stok Masuk</h1>
        <p class="text-sm text-gray-500">Catat penambahan stok bahan baku.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pencatatan Pembelian --}}
    <div class="mb-8 rounded-lg border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Tambah Stok Masuk</h2>

        <form action="{{ route('manajer.stok.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label for="tanggal" class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal
                    </label>
                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="bahan_id" class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Bahan
                    </label>
                    <select
                        name="bahan_id"
                        id="bahan_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none"
                    >
                        <option value="">Pilih bahan</option>
                        @foreach ($bahan as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('bahan_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama }} ({{ $item->satuan_dasar }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="mb-2 block text-sm font-medium text-gray-700">
                        Jumlah Masuk
                    </label>
                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        value="{{ old('jumlah') }}"
                        min="0.001"
                        step="0.001"
                        placeholder="Masukkan jumlah"
                        required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none"
                    >
                </div>
            </div>

            <div class="mt-5">
                <button
                    type="submit"
                    class="rounded-lg bg-[#F47B20] px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600"
                >
                    Simpan Stok Masuk
                </button>
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Pembelian --}}
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">Riwayat Stok Masuk</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Nama Bahan</th>
                        <th class="px-4 py-3">Jumlah Masuk</th>
                        <th class="px-4 py-3">Dicatat Oleh</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($pembelian as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </td>
                            <td class="px-4 py-3">{{ $item->nama_bahan }}</td>
                            <td class="px-4 py-3">
                                {{ number_format($item->jumlah, 3, ',', '.') }}
                                {{ $item->satuan_dasar }}
                            </td>
                            <td class="px-4 py-3">{{ $item->nama_user }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Belum ada riwayat stok masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection