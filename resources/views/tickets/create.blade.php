@extends('layouts.app')

@section('title', 'Pembelian Tiket - PEPSC')

@section('content')

<div class="mx-auto max-w-3xl">

    <!-- Header -->

    <div class="mb-6">

        <div class="mb-2 text-sm font-semibold text-primary">
            TRANSAKSI BARU
        </div>

        <h1 class="text-2xl font-black text-slate-900 sm:text-3xl">
            Pembelian Tiket
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Masukkan data pembeli dan jumlah tiket.
        </p>

    </div>


    <!-- Purchase Form -->

    <form
        id="purchase-form"
        method="POST"
        action="{{ route('tickets.store') }}"
    >

        @csrf


        <!-- Customer Information -->

        <div class="rounded-2xl bg-white p-5 shadow-soft sm:p-6">

            <h2 class="mb-5 text-lg font-bold text-slate-900">
                Data Pembeli
            </h2>


            <!-- Buyer Name -->

            <div class="mb-5">

                <label
                    for="buyer_name"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Nama Pembeli
                </label>

                <input
                    id="buyer_name"
                    name="buyer_name"
                    type="text"
                    value="{{ old('buyer_name') }}"
                    class="form-input"
                    placeholder="Masukkan nama pembeli"
                    required
                >

                @error('buyer_name')

                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- Phone -->

            <div class="mb-5">

                <label
                    for="phone"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Nomor Telepon
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    class="form-input"
                    placeholder="08xxxxxxxxxx"
                    inputmode="tel"
                    required
                >

                @error('phone')

                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- Quantity -->

            <div>

                <label
                    for="ticket_quantity"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Jumlah Tiket
                </label>

                <input
                    id="ticket_quantity"
                    name="ticket_quantity"
                    type="number"
                    value="{{ old('ticket_quantity', 1) }}"
                    min="1"
                    max="20"
                    class="form-input"
                    required
                >

                @error('ticket_quantity')

                    <p class="mt-1 text-xs text-red-500">
                        {{ $message }}
                    </p>

                @enderror

            </div>

        </div>


        <!-- Price Summary -->

        <div class="mt-5 rounded-2xl bg-primary p-5 text-white shadow-soft sm:p-6">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-white/70">
                        Harga Satuan
                    </p>

                    <p
                        id="unit_price"
                        data-price="{{ $ticketPrice }}"
                        class="mt-1 text-lg font-bold"
                    >
                        Rp {{ number_format($ticketPrice, 0, ',', '.') }}
                    </p>

                </div>


                <div class="text-right">

                    <p class="text-sm text-white/70">
                        Total Bayar
                    </p>

                    <p
                        id="total_price"
                        class="mt-1 text-2xl font-black"
                    >
                        Rp 0
                    </p>

                </div>

            </div>

        </div>


        <!-- Continue -->

        <button
            id="continue-payment"
            type="button"
            class="btn-primary mt-5 w-full bg-secondary hover:bg-primary"
        >
            Lanjut ke Pembayaran
        </button>


        <!-- Payment Section -->

        <div
            id="payment-section"
            class="mt-5 hidden rounded-2xl bg-white p-5 shadow-soft sm:p-6"
        >

            <div class="mb-6">

                <div class="mb-2 text-sm font-bold text-accent">
                    PEMBAYARAN
                </div>

                <h2 class="text-xl font-black text-slate-900">
                    Scan QRIS
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Silakan lakukan pembayaran melalui QRIS.
                    Setelah pembayaran berhasil, klik tombol
                    konfirmasi di bawah.
                </p>

            </div>


            <!-- QRIS -->

            <div class="flex justify-center">

                <div class="rounded-2xl border border-slate-200 bg-white p-4">

                    <img
                        src="{{ asset('images/qris.png') }}"
                        alt="QRIS PEPSC"
                        class="h-auto w-64 max-w-full"
                    >

                </div>

            </div>


            <!-- Warning -->

            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">

                <div class="flex gap-3">

                    <div class="text-xl">
                        ⚠️
                    </div>

                    <div>

                        <p class="text-sm font-bold text-amber-800">
                            Pastikan pembayaran telah diterima.
                        </p>

                        <p class="mt-1 text-xs leading-5 text-amber-700">
                            Klik tombol konfirmasi hanya setelah
                            pembayaran berhasil dilakukan.
                        </p>

                    </div>

                </div>

            </div>


            <!-- Confirm -->

            <button
                type="submit"
                class="btn-primary mt-5 w-full"
            >
                ✓ Konfirmasi Pembayaran
            </button>

        </div>

    </form>

</div>

@endsection