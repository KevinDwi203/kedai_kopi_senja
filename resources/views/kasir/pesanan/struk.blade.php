@extends('layouts.app')

@section('title', 'Struk Pesanan')

@section('content')

<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Struk Pesanan</h1>
            <p class="text-sm text-gray-500 mt-1">
                Pesanan berhasil dibuat.
            </p>
        </div>

        <span class="px-3 py-2 bg-green-100 text-green-700 rounded-lg text-sm font-semibold">
            Berhasil
        </span>
    </div>

    <div class="flex justify-center">

        <div id="struk" class="receipt bg-white shadow-lg">

            <div class="text-center">

                <h2 class="text-xl font-black uppercase tracking-wide">
                    KEDAI KOPI SENJA
                </h2>

                <p>Tempat Nongkrong dan Menikmati Kopi</p>
                <p>Selamat Datang!</p>

            </div>

            <div class="garis"></div>

            <div class="info">

                <div>
                    <span>No. Transaksi</span>
                    <span>{{ $kodePesanan }}</span>
                </div>

                <div>
                    <span>Tanggal</span>
                    <span>{{ \Carbon\Carbon::parse($pesanan->dibuatpada)->format('d/m/Y') }}</span>
                </div>

                <div>
                    <span>Waktu</span>
                    <span>{{ \Carbon\Carbon::parse($pesanan->dibuatpada)->format('H:i:s') }}</span>
                </div>

                <div>
                    <span>Kasir</span>
                    <span>{{ $pesanan->user->nama ?? '-' }}</span>
                </div>

                <div>
                    <span>No. Meja</span>
                    <span>{{ $pesanan->nomor_meja }}</span>
                </div>

            </div>

            <div class="garis"></div>

            <div class="font-bold mb-2">
                DETAIL PESANAN
            </div>

            @foreach ($pesanan->itemPesanan as $item)

                <div class="item">

                    <div class="nama-menu">
                        {{ $item->menu->nama ?? 'Menu tidak ditemukan' }}
                    </div>

                    <div class="rincian">
                        <span>
                            {{ $item->jumlah }} x
                            {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </span>

                        <span>
                            {{ number_format($item->harga_satuan * $item->jumlah, 0, ',', '.') }}
                        </span>
                    </div>

                </div>

            @endforeach

            <div class="garis"></div>

            <div class="total-area">

                <div>
                    <span>Subtotal</span>
                    <span>{{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
                </div>

                <div>
                    <span>Service Charge (5%)</span>
                    <span>{{ number_format($pesanan->service_charge, 0, ',', '.') }}</span>
                </div>

                <div>
                    <span>Pajak (10%)</span>
                    <span>{{ number_format($pesanan->pajak, 0, ',', '.') }}</span>
                </div>

                <div class="garis"></div>

                <div class="grand-total">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
                </div>

            </div>

            <div class="garis"></div>

            <div class="info">

                <div>
                    <span>Pembayaran</span>
                    <span class="uppercase">{{ $pesanan->metode_bayar }}</span>
                </div>

                <div>
                    <span>Status</span>
                    <span class="uppercase">{{ $pesanan->status }}</span>
                </div>

            </div>

            <div class="garis"></div>

            <div class="text-center footer-struk">

                <p class="font-bold">TERIMA KASIH</p>
                <p>Atas kunjungan Anda</p>
                <p>Selamat menikmati pesanan Anda!</p>

                <div class="mt-4">
                    <p>*** KEDAI KOPI SENJA ***</p>
                </div>

            </div>

        </div>

    </div>

    <div class="flex flex-wrap gap-3 print:hidden">

        <button
            onclick="window.print()"
            class="flex-1 bg-[#F47B20] text-white py-3 rounded-lg font-semibold hover:bg-orange-600 transition">
            Cetak Struk
        </button>

        <a
            href="{{ route('kasir.pesanan.create') }}"
            class="flex-1 text-center border border-gray-300 py-3 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition">
            Buat Pesanan Baru
        </a>

        <a
            href="{{ route('kasir.dashboard') }}"
            class="flex-1 text-center border border-gray-300 py-3 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition">
            Dashboard
        </a>
    </div>

</div>

<style>
    .receipt {
        width: 80mm;
        max-width: 100%;
        padding: 20px 15px;
        color: #000;
        font-family: 'Courier New', monospace;
        font-size: 12px;
        line-height: 1.5;
    }

    .garis {
        border-top: 1px dashed #000;
        margin: 12px 0;
    }

    .info > div,
    .total-area > div,
    .rincian {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .info > div {
        margin-bottom: 3px;
    }

    .item {
        margin-bottom: 10px;
    }

    .nama-menu {
        font-weight: bold;
        margin-bottom: 2px;
    }

    .rincian {
        padding-left: 10px;
    }

    .total-area > div {
        margin-bottom: 5px;
    }

    .grand-total {
        font-weight: bold;
        font-size: 14px;
        margin-top: 5px;
    }

    .footer-struk {
        line-height: 1.8;
    }

    @media print {

        @page {
            size: 80mm auto;
            margin: 0;
        }

        html,
        body {
            width: 80mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        body * {
            visibility: hidden !important;
        }

        #struk,
        #struk * {
            visibility: visible !important;
        }

        #struk {
            position: absolute;
            left: 0;
            top: 0;
            width: 80mm;
            max-width: none;
            padding: 5mm;
            margin: 0;
            box-shadow: none;
            border: none;
        }

        .print\:hidden {
            display: none !important;
        }

    }
</style>

@endsection