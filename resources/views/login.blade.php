<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Login</title>
</head>
<body>
    <div class = "flex flex-row min-h-screen w-full">
        {{-- bagian kiri --}}
    <div class="w-2/5 bg-[#F47B20] flex flex-col justify-center items-center p-8 text-white">
        <div class="flex flex-col items-center text-center space-y-1">
            <h1 class="text-3xl font-bold">Kedai Kopi Senja</h1>
            <img src="{{ asset('assets/Senja.png') }}" alt="Logo Kedai Kopi Senja" class="w-72 h-auto my-2 drop-shadow-md">
            <div class="max-w-xs text-xs text-orange-100 leading-relaxed mt-2">Sistem Manajemen Operasional & Transaksi Kasir </div>
        </div>
    </div>

        {{-- Bagian Kanan --}}
        <div class = "w-3/5 bg-[#F4F4F4] flex flex-col justify-center items-center p-8">
            <h1 class = "text-3xl font-bold">Selamat Datang</h1>
            <p class = "text-lg my-4">Silakan login untuk mengakses sistem</p>
            <div class = "bg-white p-8 rounded-lg shadow-md w-full max-w-md">
                <h2 class = "text-2xl font-bold mb-4 text-center">Login</h2>
                
                @if ($errors->any())
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-5">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>

                        <div>
                            <p class="font-semibold text-sm">Login Gagal!</p>
                            <p class="text-xs mt-1">{{ $errors->first() }}</p>
                        </div>
                    </div>
                @endif
                <form action="{{route('login.process')}}" method="POST">
                    @csrf
                    <div class = "mb-4">
                        <h3 class = "text-lg m-1">USERNAME</h3>
                        <input class="w-full border border-gray-300 rounded-lg p-2"
                            type="text"
                            name="username"
                            id="username"
                            placeholder="Masukkan Username..."
                            value="{{ old('username') }}"
                            required>
                        <br><br>

                        <h3 class = "text-lg m-1">PASSWORD</h3>
                        <input class="w-full border border-gray-300 rounded-lg p-2"
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan Password..."
                            required>
                        <br><br>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" class="form-checkbox h-5 w-5 text-blue-500">
                                <span class="ml-2 text-gray-700 whitespace-nowrap">Ingat Saya</span>
                            </label>
                            <a href="#" class="text-orange-500 hover:underline w-full text-right block">Lupa Password?</a>
                        </div>
                        
                        <button class = "bg-[#F47B20] text-white py-2 px-4 rounded-lg w-full mt-4 hover:bg-orange-600 transition duration-300">Login</button>
                        <div class="mt-4 text-center">
                            <footer>
                                <p class="text-xs text-gray-500">&copy; 2026 Kedai Kopi Senja. All rights reserved.</p>
                            </footer>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>