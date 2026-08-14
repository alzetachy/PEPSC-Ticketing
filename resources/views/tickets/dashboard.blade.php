@extends('layouts.app')

@section('title', 'Dashboard - PEPSC')

@section('content')

<div class="mx-auto max-w-7xl">

    <!-- Header -->

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>

            <div class="mb-2 text-sm font-semibold text-primary">
                DASHBOARD
            </div>

            <h1 class="text-2xl font-black text-slate-900 sm:text-3xl">
                Riwayat Transaksi
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Pantau transaksi tiket PEPSC secara real-time.
            </p>

        </div>


        <a
            href="{{ route('tickets.create') }}"
            class="btn-primary"
        >
            + Pembelian Baru
        </a>

    </div>


    <!-- Statistic Cards -->

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

        <!-- Transactions -->

        <div class="rounded-2xl bg-white p-5 shadow-soft">

            <p class="text-xs font-semibold uppercase text-slate-400">
                Transaksi
            </p>

            <p class="mt-2 text-2xl font-black text-primary">
                {{ number_format($totalTransactions) }}
            </p>

        </div>


        <!-- Tickets -->

        <div class="rounded-2xl bg-white p-5 shadow-soft">

            <p class="text-xs font-semibold uppercase text-slate-400">
                Tiket Terjual
            </p>

            <p class="mt-2 text-2xl font-black text-secondary">
                {{ number_format($totalTickets) }}
            </p>

        </div>


        <!-- Revenue -->

        <div class="col-span-2 rounded-2xl bg-primary p-5 text-white shadow-soft">

            <p class="text-xs font-semibold uppercase text-white/60">
                Total Pendapatan
            </p>

            <p class="mt-2 text-2xl font-black sm:text-3xl">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>

        </div>

    </div>


    <!-- Transaction Table -->

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-soft">

        <div class="border-b border-slate-100 p-5">

            <h2 class="font-bold text-slate-900">
                Daftar Transaksi
            </h2>

        </div>


        <!-- Desktop Table -->

        <div class="hidden overflow-x-auto md:block">

            <table class="w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                            Pembeli
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                            No. Telepon
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-bold uppercase text-slate-500">
                            Tiket
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-bold uppercase text-slate-500">
                            Total
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-bold uppercase text-slate-500">
                            Waktu
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-bold uppercase text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-center text-xs font-bold uppercase text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($transactions as $transaction)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4">

                                <div class="font-semibold text-slate-800">
                                    {{ $transaction->buyer_name }}
                                </div>

                                @if($transaction->creator)

                                    <div class="mt-1 text-xs text-slate-400">
                                        {{ $transaction->creator->name }}
                                    </div>

                                @endif

                            </td>


                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $transaction->phone }}
                            </td>


                            <td class="px-5 py-4 text-center font-bold text-slate-800">
                                {{ $transaction->ticket_quantity }}
                            </td>


                            <td class="px-5 py-4 text-right font-bold text-slate-800">

                                Rp
                                {{ number_format($transaction->total_price, 0, ',', '.') }}

                            </td>


                            <td class="px-5 py-4 text-sm text-slate-500">

                                {{ $transaction->created_at->format('d/m/Y') }}

                                <div class="text-xs text-slate-400">
                                    {{ $transaction->created_at->format('H:i') }}
                                </div>

                            </td>


                            <td class="px-5 py-4 text-center">

                                @if($transaction->payment_status === 'paid')

                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        PAID
                                    </span>

                                @else

                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                        CANCELLED
                                    </span>

                                @endif

                            </td>


                            <td class="px-5 py-4">

                                <div class="flex justify-center gap-2">

                                    <a
                                        href="{{ route('tickets.edit', $transaction) }}"
                                        class="rounded-lg bg-accent px-3 py-2 text-xs font-bold text-slate-900 transition hover:opacity-80"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        method="POST"
                                        action="{{ route('tickets.destroy', $transaction) }}"
                                        class="delete-form"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-danger"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-12 text-center"
                            >

                                <div class="text-4xl">
                                    🎟️
                                </div>

                                <p class="mt-3 font-semibold text-slate-700">
                                    Belum ada transaksi.
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Transaksi baru akan muncul di sini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- Mobile Cards -->

        <div class="divide-y divide-slate-100 md:hidden">

            @forelse($transactions as $transaction)

                <div class="p-5">

                    <div class="flex items-start justify-between gap-3">

                        <div>

                            <h3 class="font-bold text-slate-900">
                                {{ $transaction->buyer_name }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $transaction->phone }}
                            </p>

                        </div>


                        @if($transaction->payment_status === 'paid')

                            <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                PAID
                            </span>

                        @else

                            <span class="shrink-0 rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                CANCELLED
                            </span>

                        @endif

                    </div>


                    <div class="mt-4 grid grid-cols-2 gap-3">

                        <div class="rounded-xl bg-slate-50 p-3">

                            <p class="text-xs text-slate-400">
                                Jumlah Tiket
                            </p>

                            <p class="mt-1 font-bold text-slate-800">
                                {{ $transaction->ticket_quantity }}
                            </p>

                        </div>


                        <div class="rounded-xl bg-slate-50 p-3">

                            <p class="text-xs text-slate-400">
                                Total Bayar
                            </p>

                            <p class="mt-1 text-sm font-bold text-primary">
                                Rp
                                {{ number_format($transaction->total_price, 0, ',', '.') }}
                            </p>

                        </div>

                    </div>


                    <div class="mt-3 flex items-center justify-between">

                        <p class="text-xs text-slate-400">

                            {{ $transaction->created_at->format('d/m/Y H:i') }}

                        </p>


                        <div class="flex gap-2">

                            <a
                                href="{{ route('tickets.edit', $transaction) }}"
                                class="rounded-lg bg-accent px-3 py-2 text-xs font-bold text-slate-900"
                            >
                                Edit
                            </a>


                            <form
                                method="POST"
                                action="{{ route('tickets.destroy', $transaction) }}"
                                class="delete-form"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-red-500 px-3 py-2 text-xs font-bold text-white"
                                >
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-10 text-center">

                    <div class="text-4xl">
                        🎟️
                    </div>

                    <p class="mt-3 font-semibold">
                        Belum ada transaksi.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- Pagination -->

        @if($transactions->hasPages())

            <div class="border-t border-slate-100 p-5">

                {{ $transactions->links() }}

            </div>

        @endif

    </div>

</div>

@endsection