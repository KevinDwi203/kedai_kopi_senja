@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    {{-- Form Tambah Resep Baru --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola Resep</h1>
            <p class="mt-1 text-sm text-gray-500">
                Atur komposisi bahan untuk setiap menu.
            </p>
        </div>

        <a href="{{ route('manajer.resep.index', ['aksi' => 'tambah']) }}"
            class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">
            + Tambah Resep
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Form Tambah / Edit Komposisi Resep Multi-Bahan --}}
    @if ($formTampil)
        <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">

            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $editMenu ? 'Edit Resep' : 'Tambah Resep' }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan bahan dan takaran untuk menu.
                    </p>
                </div>

                <a href="{{ route('manajer.resep.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700">
                    Tutup
                </a>
            </div>

            <form
                action="{{ $editMenu ? route('manajer.resep.update', $editMenu->id) : route('manajer.resep.store') }}"
                method="POST">

                @csrf

                @if ($editMenu)
                    @method('PUT')
                @endif

                {{-- Pilihan menu: jika tambah baru hanya menampilkan menu yang belum punya resep --}}
                @if (!$editMenu)
                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Menu
                        </label>

                        <select name="menu_id"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500"
                            required>

                            <option value="">Pilih Menu</option>

                            @foreach ($menuTanpaResep as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('menu_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                @else
                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Nama Menu
                        </label>

                        <input type="text"
                            value="{{ $editMenu->nama }}"
                            class="w-full rounded-lg border-gray-300 bg-gray-100 text-sm"
                            disabled>
                    </div>
                @endif

                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-800">
                        Komposisi Bahan
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Gunakan satuan dasar bahan: g, ml, atau pcs.
                    </p>
                </div>

                {{-- Baris isian multi-bahan dan takaran resep --}}
                <div class="space-y-4">
                    @foreach ($formRows as $index => $row)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Bahan {{ $index + 1 }}
                                </label>

                                <select name="bahan_id[]"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">

                                    <option value="">Pilih Bahan</option>

                                    @foreach ($bahan as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('bahan_id.' . $index, $row['bahan_id']) == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama }} ({{ trim($item->satuan_dasar) }})
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">
                                    Takaran
                                </label>

                                <input type="number"
                                    name="takaran[]"
                                    value="{{ old('takaran.' . $index, $row['takaran']) }}"
                                    min="0.001"
                                    step="0.001"
                                    placeholder="Masukkan takaran"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500">
                            </div>

                        </div>
                    @endforeach
                </div>

                <p class="mt-3 text-xs text-gray-500">
                    Untuk menghapus bahan dari resep, kosongkan pilihan bahan dan takarannya pada baris tersebut.
                </p>

                <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('manajer.resep.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-orange-500 px-5 py-2 text-sm font-medium text-white hover:bg-orange-600">
                        {{ $editMenu ? 'Simpan Perubahan' : 'Simpan Resep' }}
                    </button>
                </div>

            </form>
        </div>
    @endif

    {{-- Menampilkan Daftar Resep dan Rincian Komposisinya --}}
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

        <div class="border-b border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-800">
                Daftar Resep
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar komposisi bahan setiap menu.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-medium">No</th>
                        <th class="px-6 py-4 font-medium">Nama Menu</th>
                        <th class="px-6 py-4 font-medium">Komposisi Bahan</th>
                        <th class="px-6 py-4 font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($resep as $menuId => $daftarBahan)
                        <tr class="transition hover:bg-gray-50">

                            <td class="px-6 py-4 text-gray-600">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $daftarBahan->first()->nama_menu }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    @foreach ($daftarBahan as $item)
                                        <p class="text-gray-700">
                                            {{ $item->nama_bahan }}
                                            <span class="text-gray-500">
                                                ({{ rtrim(rtrim(number_format($item->takaran, 3, '.', ''), '0'), '.') }}
                                                {{ trim($item->satuan_dasar) }})
                                            </span>
                                        </p>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('manajer.resep.index', ['edit' => $menuId]) }}"
                                    class="font-medium text-orange-500 hover:text-orange-600">
                                    Edit
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data resep.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection