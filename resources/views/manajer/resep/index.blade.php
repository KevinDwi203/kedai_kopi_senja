@extends('layouts.app')

@section('title', 'Kelola Resep')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 whitespace-nowrap">Kelola Resep</h1>
            <p class="text-sm text-gray-500 mt-1 whitespace-nowrap">
                Pengaturan takaran komposisi bahan baku per menu
            </p>
        </div>
        <div class="flex justify-end w-full gap-4">
            <button type="button" onclick="document.getElementById('TambahResep').classList.remove('hidden')" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                + Atur Resep Menu
            </button>
        </div>
    </div>

    <div class="flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="py-3 px-4 text-left">Nama Menu</th>
                        <th class="py-3 px-4 text-left">Komposisi Bahan & Takaran</th>
                        <th class="py-3 px-4 text-left">Estimasi HPP</th>
                        <th class="py-3 px-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium text-gray-800">Caffe Latte</td>
                        <td class="py-3 px-4">
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 text-xs rounded-md bg-orange-50 text-orange-800 border border-orange-200">Biji Kopi: 18 g</span>
                                <span class="px-2.5 py-1 text-xs rounded-md bg-orange-50 text-orange-800 border border-orange-200">Susu UHT: 150 ml</span>
                                <span class="px-2.5 py-1 text-xs rounded-md bg-orange-50 text-orange-800 border border-orange-200">Gula: 15 g</span>
                            </div>
                        </td>
                        <td class="py-3 px-4">Rp 8.500</td>
                        <td class="py-3 px-4 whitespace-nowrap flex gap-3">
                            <button type="button" onclick="document.getElementById('EditResep').classList.remove('hidden')" class="text-blue-600 hover:text-blue-900 font-medium">
                                Edit
                            </button>
                            <button type="button" class="text-red-600 hover:text-red-900 font-medium">
                                Hapus
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Resep --}}
    <div id="TambahResep" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
            <h2 class="text-xl font-bold mb-4">Atur Resep Menu</h2>
            <form action="#" method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Pilih Menu</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">-- Pilih Menu --</option>
                        <option value="1">Caffe Latte</option>
                        <option value="2">Matcha Latte</option>
                    </select>
                </div>

                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-gray-700 font-medium">Daftar Bahan Baku</label>
                        <button type="button" class="text-sm text-[#F47B20] hover:underline font-medium">+ Tambah Baris Bahan</button>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex gap-2 items-center">
                            <select class="w-2/3 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">Pilih Bahan</option>
                                <option value="gula">Gula (g)</option>
                                <option value="susu">Susu UHT (ml)</option>
                            </select>
                            <input type="number" placeholder="Takaran" class="w-1/3 border border-gray-300 rounded-lg p-2 text-sm">
                            <button type="button" class="text-red-500 hover:text-red-700 px-2 font-bold">&times;</button>
                        </div>
                        <div class="flex gap-2 items-center">
                            <select class="w-2/3 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">Pilih Bahan</option>
                                <option value="gula">Gula (g)</option>
                                <option value="susu" selected>Susu UHT (ml)</option>
                            </select>
                            <input type="number" value="150" placeholder="Takaran" class="w-1/3 border border-gray-300 rounded-lg p-2 text-sm">
                            <button type="button" class="text-red-500 hover:text-red-700 px-2 font-bold">&times;</button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="document.getElementById('TambahResep').classList.add('hidden')" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
                        Batal
                    </button>
                    <button type="button" onclick="document.getElementById('TambahResep').classList.add('hidden')" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                        Simpan Resep
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Resep --}}
    <div id="EditResep" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
            <h2 class="text-xl font-bold mb-4">Edit Resep: Caffe Latte</h2>
            <form action="#" method="POST">
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-gray-700 font-medium">Komposisi Bahan</label>
                        <button type="button" class="text-sm text-[#F47B20] hover:underline font-medium">+ Tambah Baris Bahan</button>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="flex gap-2 items-center">
                            <select class="w-2/3 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="gula" selected>Gula (g)</option>
                                <option value="susu">Susu UHT (ml)</option>
                            </select>
                            <input type="number" value="15" class="w-1/3 border border-gray-300 rounded-lg p-2 text-sm">
                            <button type="button" class="text-red-500 hover:text-red-700 px-2 font-bold">&times;</button>
                        </div>
                        <div class="flex gap-2 items-center">
                            <select class="w-2/3 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <option value="gula">Gula (g)</option>
                                <option value="susu" selected>Susu UHT (ml)</option>
                            </select>
                            <input type="number" value="150" class="w-1/3 border border-gray-300 rounded-lg p-2 text-sm">
                            <button type="button" class="text-red-500 hover:text-red-700 px-2 font-bold">&times;</button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" onclick="document.getElementById('EditResep').classList.add('hidden')" class="bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition duration-300">
                        Batal
                    </button>
                    <button type="button" onclick="document.getElementById('EditResep').classList.add('hidden')" class="bg-[#F47B20] text-white py-2 px-4 rounded-lg hover:bg-orange-600 transition duration-300">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection