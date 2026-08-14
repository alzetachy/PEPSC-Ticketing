@extends('layouts.app')

@section('title', 'Edit Transaksi - PEPSC')

@section('content')

<div class="mx-auto max-w-2xl">

    <div class="mb-6">

        <div class="mb-2 text-sm font-semibold text-primary">
            ADMIN / PETUGAS
        </div>

        <h1 class="text-2xl font-black text-slate-900">
            Edit Transaksi
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Perbaiki data transaksi jika terdapat kesalahan pencatatan.
        </p>

    </div>


    <form
        method="POST"
        action="{{ route('tickets.update', $ticket) }}"
        class="rounded-2xl bg-white p-5 shadow-soft sm:p-6"
    >

        @csrf

        @method('PUT')


        <!-- Name -->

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
                value="{{ old('buyer_name', $ticket->buyer_name) }}"
                class="form-input"
                required
            >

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
                value="{{ old('phone', $ticket->phone) }}"
                class="form-input"
                required
            >

        </div>


        <!-- Quantity -->

        <div class="mb-5">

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
                min="1"
                max="20"
                value="{{ old('ticket_quantity', $ticket->ticket_quantity) }}"
                class="form-input"
                required
            >

        </div>


        <!-- Status -->

        <div class="mb-6">

            <label
                for="payment_status"
                class="mb-2 block text-sm font-semibold text-slate-700"
            >
                Status Pembayaran
            </label>

            <select
                id="payment_status"
                name="payment_status"
                class="form-input"
                required
            >

                <option
                    value="paid"
                    @selected(old('payment_status', $ticket->payment_status) === 'paid')
                >
                    PAID
                </option>

                <option
                    value="cancelled"
                    @selected(old('payment_status', $ticket->payment_status) === 'cancelled')
                >
                    CANCELLED
                </option>

            </select>

        </div>


        <!-- Info -->

        <div class="mb-6 rounded-xl bg-background p-4">

            <div class="grid grid-cols-2 gap-4">

                <div>

                    <p class="text-xs text-slate-500">
                        Harga Satuan
                    </p>

                    <p class="mt-1 font-bold text-slate-800">
                        Rp
                        {{ number_format($ticket->unit_price, 0, ',', '.') }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-500">
                        Total Saat Ini
                    </p>

                    <p class="mt-1 font-bold text-primary">
                        Rp
                        {{ number_format($ticket->total_price, 0, ',', '.') }}
                    </p>

                </div>

            </div>

        </div>


        <!-- Buttons -->

        <div class="flex flex-col gap-3 sm:flex-row">

            <button
                type="submit"
                class="btn-primary flex-1"
            >
                Simpan Perubahan
            </button>

            <a
                href="{{ route('tickets.dashboard') }}"
                class="btn-secondary flex-1"
            >
                Batal
            </a>

        </div>

    </form>

</div>

@endsection