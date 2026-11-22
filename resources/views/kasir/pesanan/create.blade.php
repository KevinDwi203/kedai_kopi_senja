@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">Buat Pesanan</h1>
        <p class="text-sm text-gray-500 mt-1">
            Pilih menu dan masukkan detail pesanan pelanggan.
        </p>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <p class="font-semibold mb-1">Pesanan belum dapat diproses:</p>

            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kasir.pesanan.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-5">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

                    <h2 class="text-lg font-bold text-gray-800 mb-4">
                        Informasi Pesanan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Meja
                            </label>

                            <select
                                name="nomor_meja"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                                required
                            >
                                <option value="">Pilih Nomor Meja</option>
                                @for ($i = 1; $i <= 10; $i++)
                                    @php $terisi = in_array($i, $mejaTerisi ?? []); @endphp
                                    <option value="{{ $i }}" 
                                        {{ old('nomor_meja') == $i ? 'selected' : '' }}
                                        {{ $terisi ? 'disabled class=text-gray-400 bg-gray-100' : '' }}
                                    >
                                        Meja {{ $i }} {{ $terisi ? '(Sedang Digunakan)' : '' }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Metode Pembayaran
                            </label>

                            <select
                                name="metode_bayar"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                                required
                            >
                                <option value="">Pilih Pembayaran</option>
                                <option value="tunai" {{ old('metode_bayar') == 'tunai' ? 'selected' : '' }}>
                                    Tunai
                                </option>
                                <option value="qris" {{ old('metode_bayar') == 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">
                                Daftar Menu
                            </h2>
                            <p class="text-sm text-gray-500 mt-1">
                                Pilih menu dan tentukan jumlah porsinya.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        @forelse ($menu as $item)

                            <div class="border border-gray-200 rounded-xl p-4 {{ !$item->bisa_dipesan ? 'bg-gray-50 opacity-70' : '' }}">

                                <div class="flex justify-between gap-3">

                                    <div>
                                        <h3 class="font-semibold text-gray-800">
                                            {{ $item->nama }}
                                        </h3>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ ucfirst($item->kategori) }}
                                        </p>

                                        <p class="text-[#F47B20] font-bold mt-3">
                                            Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    @if ($item->bisa_dipesan)
                                        <span class="text-xs font-semibold text-green-700 bg-green-100 px-2 py-1 rounded-full h-fit">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-1 rounded-full h-fit">
                                            Habis
                                        </span>
                                    @endif

                                </div>

                                <div class="mt-4">
                                    <label class="block text-xs text-gray-500 mb-1">
                                        Jumlah Porsi
                                    </label>

                                    <input
                                        type="number"
                                        name="items[{{ $item->id }}]"
                                        min="0"
                                        value="{{ old('items.' . $item->id, 0) }}"
                                        data-id="{{ $item->id }}"
                                        data-harga="{{ $item->harga_jual }}"
                                        class="jumlah-menu w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none"
                                        {{ !$item->bisa_dipesan ? 'disabled' : '' }}
                                    >
                                </div>

                            </div>

                        @empty

                            <div class="col-span-2 text-center py-10 text-gray-400">
                                Belum ada menu yang tersedia.
                            </div>

                        @endforelse

                    </div>
                </div>

            </div>

            <div class="lg:col-span-1">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 sticky top-5">

                    <h2 class="text-lg font-bold text-gray-800 mb-5">
                        Ringkasan Pesanan
                    </h2>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span id="subtotal">Rp 0</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Service Charge (5%)</span>
                            <span id="service-charge">Rp 0</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Pajak (10%)</span>
                            <span id="pajak">Rp 0</span>
                        </div>

                        <div class="border-t border-gray-200 pt-4 flex justify-between font-bold text-base">
                            <span>Total</span>
                            <span id="total" class="text-[#F47B20]">Rp 0</span>
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="w-full mt-6 bg-[#F47B20] text-white py-3 rounded-lg font-semibold hover:bg-orange-600 transition"
                    >
                        Buat Pesanan
                    </button>

                    <a
                        href="{{ route('kasir.dashboard') }}"
                        class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700"
                    >
                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
    const inputs = document.querySelectorAll('.jumlah-menu');

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function hitungTotal() {
        let subtotal = 0;

        inputs.forEach(input => {
            const jumlah = parseInt(input.value) || 0;
            const harga = parseFloat(input.dataset.harga);

            subtotal += jumlah * harga;
        });

        const serviceCharge = subtotal * 0.05;
        const pajak = subtotal * 0.10;
        const total = subtotal + serviceCharge + pajak;

        document.getElementById('subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('service-charge').textContent = formatRupiah(serviceCharge);
        document.getElementById('pajak').textContent = formatRupiah(pajak);
        document.getElementById('total').textContent = formatRupiah(total);
    }

    inputs.forEach(input => {
        input.addEventListener('input', hitungTotal);
    });

    hitungTotal();
</script>

@endsection