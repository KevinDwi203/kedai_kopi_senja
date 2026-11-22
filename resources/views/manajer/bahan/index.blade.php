@extends('layouts.app')

@section('title', 'Kelola Bahan')

@section('content')

    <div class="flex items-center justify-between mb-6 ">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 whitespace-nowrap">Kelola Bahan</h1>
            <p class="text-sm text-gray-500 mt-1 whitespace-nowrap">
                Pengelolaan bahan baku 
            </p>
        </div>
        <div class="flex justify-end items-center w-full gap-4">
            <button type="button" onclick="document.getElementById('TambahBahan').classList.remove('hidden')" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                + Tambah Bahan
            </button>

            <form action="{{ route('manajer.bahan.sinkronisasi') }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow font-medium text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Sinkronisasi Harga Supplier
                </button>
            </form>
        </div>
    </div>
    @if (session('success'))
        <div class="mb-5 flex items-center rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="mb-5 flex items-center rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm font-medium text-yellow-700">
            {{ session('warning') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 flex items-center rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <div class="flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Nama Bahan</th>
                        <th class="py-3 px-4 text-left">Satuan Dasar</th>
                        <th class="py-3 px-4 text-left">Stok</th>
                        <th class="py-3 px-4 text-left">Batas Minimum</th>
                        <th class="py-3 px-4 text-left">Harga per Satuan</th>
                        <th class="py-3 px-4 text-left">Tanggal Harga</th>
                        <th class="py-3 px-4 text-left">Status</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @forelse ($bahan as $item)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $item->nama }}</td>
                            <td class="py-3 px-4">{{ $item->satuan_dasar }}</td>
                            <td class="py-3 px-4">{{ $item->stok }}</td>
                            <td class="py-3 px-4">{{ $item->batas_minimum }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $item->harga_per_satuan ? 'Rp ' . number_format($item->harga_per_satuan, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $item->tanggal_harga ? \Carbon\Carbon::parse($item->tanggal_harga)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($item->stok <= 0)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Habis</span>
                                @elseif ($item->stok <= $item->batas_minimum)
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Menipis</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Aman</span>
                                @endif
                            </td>
    
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="document.getElementById('EditBahan{{ $item->id }}').classList.remove('hidden')"
                                    class="text-blue-600 hover:text-blue-900 font-medium">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- tambah bahan --}}
    @php
        $isTambahError = !session('edit_id') && ($errors->has('nama') || $errors->has('satuan_dasar') || $errors->has('stok') || $errors->has('batas_minimum'));
    @endphp
    <div id="TambahBahan" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 {{ $isTambahError ? '' : 'hidden' }}">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-4">Tambah Bahan</h2>
            <form action="{{ route('manajer.bahan.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="nama" class="block text-gray-700 font-medium mb-1">Nama Bahan</label>
                    <input type="text" name="nama" id="nama" value="{{ $isTambahError ? old('nama') : '' }}" placeholder="Masukkan nama bahan" class="w-full border {{ $isTambahError && $errors->has('nama') ? 'border-red-500' : 'border-gray-300' }} rounded-lg p-2" required>
                    @if ($isTambahError && $errors->has('nama'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('nama') }}</p>
                    @endif
                </div>
                <div class="mb-4">
                    <label for="satuan_dasar" class="block text-gray-700 font-medium mb-1">Satuan Dasar</label>
                    <select name="satuan_dasar" id="satuan_dasar" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        <option value="">Pilih Satuan Dasar</option>
                        <option value="g" {{ ($isTambahError && old('satuan_dasar') == 'g') ? 'selected' : '' }}>Gram (g)</option>
                        <option value="ml" {{ ($isTambahError && old('satuan_dasar') == 'ml') ? 'selected' : '' }}>Mililiter (ml)</option>
                        <option value="pcs" {{ ($isTambahError && old('satuan_dasar') == 'pcs') ? 'selected' : '' }}>Pcs</option>
                    </select>
                    @if ($isTambahError && $errors->has('satuan_dasar'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('satuan_dasar') }}</p>
                    @endif
                </div>
                <div class="mb-4">
                    <label for="stok" class="block text-gray-700 font-medium mb-1">Stok Awal</label>
                    <input type="number" name="stok" id="stok" value="{{ $isTambahError ? old('stok') : '' }}" min="0" step="0.001" placeholder="Masukkan stok awal" class="w-full border border-gray-300 rounded-lg p-2" required>
                    @if ($isTambahError && $errors->has('stok'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('stok') }}</p>
                    @endif
                </div>
                <div class="mb-4">
                    <label for="batas_minimum" class="block text-gray-700 font-medium mb-1">Batas Minimum</label>
                    <input type="number" name="batas_minimum" id="batas_minimum" value="{{ $isTambahError ? old('batas_minimum', 0) : 0 }}" min="0" step="0.001" placeholder="Masukkan batas minimum" class="w-full border border-gray-300 rounded-lg p-2" required>
                    @if ($isTambahError && $errors->has('batas_minimum'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('batas_minimum') }}</p>
                    @endif
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button"
                        onclick="document.getElementById('TambahBahan').classList.add('hidden')"
                        class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- edit bahan --}}
    @foreach ($bahan as $item)
        @php
            $isErrorThisModal = session('edit_id') == $item->id;
        @endphp
        <div id="EditBahan{{ $item->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 {{ $isErrorThisModal ? '' : 'hidden' }}">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                <h2 class="text-xl font-bold mb-4">Edit Bahan</h2>
                <form action="{{ route('manajer.bahan.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="nama_{{ $item->id }}" class="block text-gray-700 font-medium mb-1">Nama Bahan</label>
                        <input type="text" name="nama" id="nama_{{ $item->id }}" value="{{ $isErrorThisModal ? old('nama') : $item->nama }}" placeholder="Masukkan nama bahan" class="w-full border {{ $isErrorThisModal && $errors->has('nama') ? 'border-red-500' : 'border-gray-300' }} rounded-lg p-2" required>
                        @if ($isErrorThisModal && $errors->has('nama'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('nama') }}</p>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="satuan_dasar_{{ $item->id }}" class="block text-gray-700 font-medium mb-1">Satuan Dasar</label>
                        @php $selectedSatuan = $isErrorThisModal ? old('satuan_dasar') : $item->satuan_dasar; @endphp
                        <select name="satuan_dasar" id="satuan_dasar_{{ $item->id }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                            <option value="">Pilih Satuan Dasar</option>
                            <option value="g" {{ $selectedSatuan == 'g' ? 'selected' : '' }}>Gram (g)</option>
                            <option value="ml" {{ $selectedSatuan == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                            <option value="pcs" {{ $selectedSatuan == 'pcs' ? 'selected' : '' }}>Pcs</option>
                        </select>
                        @if ($isErrorThisModal && $errors->has('satuan_dasar'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('satuan_dasar') }}</p>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="stok_{{ $item->id }}" class="block text-gray-700 font-medium mb-1">Stok Bahan ({{ $item->satuan_dasar }})</label>
                        <input type="number" name="stok" id="stok_{{ $item->id }}" value="{{ $isErrorThisModal ? old('stok') : $item->stok }}" min="0" step="0.001" placeholder="Masukkan stok" class="w-full border border-gray-300 rounded-lg p-2" required>
                        @if ($isErrorThisModal && $errors->has('stok'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('stok') }}</p>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="batas_minimum_{{ $item->id }}" class="block text-gray-700 font-medium mb-1">Batas Minimum({{ $item->satuan_dasar }})</label>
                        <input type="number" name="batas_minimum" id="batas_minimum_{{ $item->id }}" value="{{ $isErrorThisModal ? old('batas_minimum') : $item->batas_minimum }}" min="0" step="0.001" placeholder="Masukkan batas minimum" class="w-full border {{ $isErrorThisModal && $errors->has('batas_minimum') ? 'border-red-500' : 'border-gray-300' }} rounded-lg p-2" required>
                        @if ($isErrorThisModal && $errors->has('batas_minimum'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('batas_minimum') }}</p>
                        @endif
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button"
                            onclick="document.getElementById('EditBahan{{ $item->id }}').classList.add('hidden')"
                            class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
                            Batal
                        </button>
                        <button type="submit" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @if (session('success'))
        <div id="toast-notif" class="fixed top-5 right-5 z-50 flex items-center gap-3 px-5 py-3.5 rounded-lg shadow-lg border bg-green-50 border-green-300 text-green-800 transition-all duration-300">
            <span class="font-bold text-lg">✓</span>
            <p class="text-sm font-medium">{{ session('success') }}</p>
            <button type="button" onclick="document.getElementById('toast-notif').remove()" class="ml-2 text-gray-400 hover:text-gray-700 font-bold">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-notif');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3500);
        </script>
    @endif
@endsection