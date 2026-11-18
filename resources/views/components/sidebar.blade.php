<aside class="w-64 h-screen bg-[#F47B20] text-white fixed flex flex-col">
    <div class="p-4 flex items-center gap-1">
        <img src="#" alt="Logo Kedai Kopi Senja" class="w-20 h-auto shrink-0">
        <h1 class="text-lg font-bold leading-tight whitespace-nowrap">Kedai Kopi Senja</h1>
    </div>

    <hr class="border-t border-white/50 mx-4">

    <div>
        <p class="px-4 py-2">{{ Auth::user()->nama }}</p>
    </div>

    <hr class="border-t border-white/50 mx-4 my-2">

    <nav class="mt-4 flex-1">
        {{-- Menu Manajer --}}
        @if(Auth::user()->role == 'manajer')
            <ul>
                <li>
                    <a href="{{ route('manajer.dashboard') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('manajer.impor.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Impor Data CSV</a>
                </li>
                <li>
                    <a href="{{ route('manajer.bahan.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Kelola Bahan</a>
                </li>
                <li>
                    <a href="{{ route('manajer.menu.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Kelola Menu</a>
                </li>
                <li>
                    <a href="{{ route('manajer.resep.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Kelola Resep</a>
                </li>
                <li>
                    <a href="{{ route('manajer.stok.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Stok Masuk</a>
                </li>
                <li>
                    <a href="{{ route('manajer.laporan.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Laporan</a>
                </li>
                <li>
                    <a href="{{ route('pengaturan.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Pengaturan Akun</a>
                </li>
            </ul>

        {{-- Menu Kasir --}}
        @elseif(Auth::user()->role == 'kasir')
            <ul>
                <li>
                    <a href="{{ route('kasir.dashboard') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('kasir.menu.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Daftar Menu</a>
                </li>

                <li>
                    <a href="{{ route('kasir.pesanan.create') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Buat Pesanan</a>
                </li>

                <li>
                    <a href="{{ route('kasir.pesanan.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Daftar Pesanan</a>
                </li>

                <li>
                    <a href="{{ route('pengaturan.index') }}" class="block px-4 py-3 hover:bg-orange-800 transition duration-300">Pengaturan Akun</a>
                </li>
            </ul>
        @endif
    </nav>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="mt-auto">
        @csrf
        <hr class="border-t border-white/50 mx-4">
        <button type="submit" class="w-full text-left px-4 py-3 hover:bg-orange-800 transition duration-300">
            Logout
        </button>
    </form>

</aside>