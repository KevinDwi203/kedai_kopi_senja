@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Akun
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi dan keamanan akun Anda.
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

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            Informasi Akun
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-gray-500">Nama</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ Auth::user()->nama }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Username</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ Auth::user()->username }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nomor Telepon</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ Auth::user()->nomor_telepon ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ ucfirst(Auth::user()->role) }}
                </p>
            </div>

        </div>

    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

        <h2 class="text-lg font-bold text-gray-800">
            Ganti Password
        </h2>

        <p class="text-sm text-gray-500 mt-1 mb-5">
            Gunakan password baru minimal 8 karakter.
        </p>

        <form action="{{ route('pengaturan.password') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password Saat Ini
                    </label>

                    <input
                        type="password"
                        name="password_lama"
                        required
                        autocomplete="current-password"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_baru"
                        required
                        autocomplete="new-password"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        name="password_baru_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                    >
                </div>

            </div>

            <div class="mt-6">
                <button
                    type="submit"
                    class="bg-[#F47B20] text-white px-5 py-2.5 rounded-lg font-semibold text-sm hover:bg-orange-600 transition"
                >
                    Simpan Password
                </button>
            </div>

        </form>

    </div>

</div>

@endsection