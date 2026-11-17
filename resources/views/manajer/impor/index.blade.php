@extends('layouts.app')

@section('title', 'Impor CSV')

@section('content')

    <div class = 'max-w-2xl mx-auto space-y-6'>
        <div>
            <h1 class = 'text-2xl font-bold text-gray-800'>Impor Data Awal CSV</h1>
            <p class = 'text-sm text-gray-500 mt-1'>Unggah file <code>bahan.csv</code> <code>menu.csv</code> <code>resep.csv</code> untuk inisialisasi data sistem</p>
        </div>

        @if (@session('succes'))
            <div class = 'rounded-lg bg-green-50 p-4 border border-green-200 text-sm text-green-700'>
                {{session('succes')}}
            </div>
        @endif

        @if ($errors->any())
            <div class = 'rounded-lg bg-red-50 p-4 border border-red-200 text-sm text-red-700 space-y-1'>
                @foreach ($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
        @endif

        <div class = 'bg-white p-6 rounded-xl border border-gray-100 shadow-sm'>
            <form action="{{route('manajer.impor.proses')}}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File <code>bahan.csv</code></label>
                    <input type="file" name="bahan_csv" accept=".csv, .txt" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File <code>menu.csv</code></label>
                    <input type="file" name="menu_csv" accept=".csv, .txt" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File <code>resep.csv</code></label>
                    <input type="file" name="resep_csv" accept=".csv, .txt" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
                <div class = "pt-4 flex justify-end">
                    <button type="submit" class = "bg-orange-500 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-orange-600 transition">
                        proses & normalisasi data
                    </button>
                </div>
            </form>                                                                                                                                                                                                                                     
        </div>
    </div>
@endsection