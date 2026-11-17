@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 whitespace-nowrap">Kelola Menu</h1>
            <p class="text-sm text-gray-500 mt-1 whitespace-nowrap">
                Pengelolaan daftar menu kafe dan harga jual
            </p>
        </div>
        <div class="flex justify-end w-full gap-4">
            <button type="button" onclick="document.getElementById('TambahMenu').classList.remove('hidden')" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                + Tambah Menu
            </button>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Nama Menu</th>
                        <th class="py-3 px-4 text-left">Kategori</th>
                        <th class="py-3 px-4 text-left">Harga Jual</th>
                        <th class="py-3 px-4 text-left">HPP</th>
                        <th class="py-3 px-4 text-left">Status</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menu as $item)
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $item->nama }}</td>
                            <td class="py-3 px-4">{{ $item->kategori }}</td>
                            <td class="py-3 px-4">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">Rp {{ number_format($item->hpp_calculated ?? 0, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                @if($item->status === 'tersedia')
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Tersedia</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Tidak Tersedia</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap flex gap-3 items-center">
                                <button type="button" onclick="document.getElementById('EditMenu{{ $item->id }}').classList.remove('hidden')" class="text-blue-600 hover:text-blue-900 font-medium">
                                    Edit
                                </button>
                                <form action="{{ route('manajer.menu.status', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $item->status === 'tersedia' ? 'text-gray-400 hover:text-gray-600' : 'text-green-600 hover:text-green-800' }} font-medium">
                                        {{ $item->status === 'tersedia' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tambah Menu --}}
    @php
        $isTambahError = !session('edit_id') && $errors->any();
    @endphp
    <div id="TambahMenu" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 {{ $isTambahError ? '' : 'hidden' }}">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-4">Tambah Menu</h2>
            <form action="{{ route('manajer.menu.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Nama Menu</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Caffe Latte" class="w-full border {{ $isTambahError && $errors->has('nama') ? 'border-red-500' : 'border-gray-300' }} rounded-lg p-2" required>
                    @if ($isTambahError && $errors->has('nama'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('nama') }}</p>
                    @endif
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Kategori</label>
                    <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        <option value="">Pilih Kategori</option>
                        <option value="kopi" {{ old('kategori') == 'kopi' ? 'selected' : '' }}>Kopi</option>
                        <option value="non-kopi" {{ old('kategori') == 'non-kopi' ? 'selected' : '' }}>Non-Kopi</option>
                        <option value="makanan" {{ old('kategori') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" placeholder="Masukkan harga jual" class="w-full border border-gray-300 rounded-lg p-2" required>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('TambahMenu').classList.add('hidden')" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Menu --}}
    @foreach ($menu as $item)
        @php
            $isErrorThisModal = session('edit_id') == $item->id;
        @endphp
        <div id="EditMenu{{$item->id}}" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 {{ $isErrorThisModal ? '' : 'hidden' }}">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                <h2 class="text-xl font-bold mb-4">Edit Menu</h2>
                <form action="{{ route('manajer.menu.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Nama Menu</label>
                        <input type="text" name="nama" value="{{ $isErrorThisModal ? old('nama') : $item->nama }}" class="w-full border {{ $isErrorThisModal && $errors->has('nama') ? 'border-red-500' : 'border-gray-300' }} rounded-lg p-2" required>
                        @if ($isErrorThisModal && $errors->has('nama'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('nama') }}</p>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Kategori</label>
                        @php $selectedKat = $isErrorThisModal ? old('kategori') : $item->kategori; @endphp
                        <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                            <option value="kopi" {{ $selectedKat === 'kopi' ? 'selected' : '' }}>Kopi</option>
                            <option value="non-kopi" {{ $selectedKat === 'non-kopi' ? 'selected' : '' }}>Non-Kopi</option>
                            <option value="makanan" {{ $selectedKat === 'makanan' ? 'selected' : '' }}>Makanan</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" value="{{ $isErrorThisModal ? old('harga_jual') : $item->harga_jual }}" class="w-full border border-gray-300 rounded-lg p-2" required>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('EditMenu{{$item->id}}').classList.add('hidden')" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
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