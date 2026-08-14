<?php

namespace App\Http\Controllers;

use App\Models\TicketTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TicketTransactionController extends Controller
{
    /**
     * Display dashboard.
     */
    public function index(): View
    {
        $transactions = TicketTransaction::with('creator')
            ->latest()
            ->paginate(15);

        $totalTransactions = TicketTransaction::count();

        $totalTickets = TicketTransaction::sum('ticket_quantity');

        $totalRevenue = TicketTransaction::where(
            'payment_status',
            'paid'
        )->sum('total_price');

        return view('tickets.dashboard', compact(
            'transactions',
            'totalTransactions',
            'totalTickets',
            'totalRevenue'
        ));
    }

    /**
     * Display purchase form.
     */
    public function create(): View
    {
        $ticketPrice = config('ticket.price');

        return view('tickets.create', compact('ticketPrice'));
    }

    /**
     * Store a new transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'buyer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'min:8',
                'max:20',
                'regex:/^[0-9+\-\s]+$/',
            ],

            'ticket_quantity' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
        ], [
            'buyer_name.required' => 'Nama pembeli wajib diisi.',

            'phone.required' => 'Nomor telepon wajib diisi.',

            'phone.regex' => 'Format nomor telepon tidak valid.',

            'ticket_quantity.required' => 'Jumlah tiket wajib diisi.',

            'ticket_quantity.min' => 'Minimal pembelian adalah 1 tiket.',

            'ticket_quantity.max' => 'Maksimal pembelian adalah 20 tiket.',
        ]);

        /*
         * IMPORTANT:
         * Harga dihitung ulang di server.
         *
         * Jangan mempercayai total_price dari JavaScript.
         */
        $unitPrice = config('ticket.price');

        $totalPrice =
            $validated['ticket_quantity'] * $unitPrice;

        TicketTransaction::create([
            'buyer_name' => $validated['buyer_name'],

            'phone' => $validated['phone'],

            'ticket_quantity' =>
                $validated['ticket_quantity'],

            'unit_price' => $unitPrice,

            'total_price' => $totalPrice,

            'payment_status' => 'paid',

            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('tickets.dashboard')
            ->with(
                'success',
                'Pembayaran berhasil dikonfirmasi dan transaksi tersimpan.'
            );
    }

    /**
     * Display edit form.
     */
    public function edit(
        TicketTransaction $ticket
    ): View {
        return view(
            'tickets.edit',
            compact('ticket')
        );
    }

    /**
     * Update transaction.
     */
    public function update(
        Request $request,
        TicketTransaction $ticket
    ): RedirectResponse {
        $validated = $request->validate([
            'buyer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'min:8',
                'max:20',
                'regex:/^[0-9+\-\s]+$/',
            ],

            'ticket_quantity' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'payment_status' => [
                'required',
                'in:paid,cancelled',
            ],
        ]);

        /*
         * Recalculate total on server.
         */
        $unitPrice = $ticket->unit_price;

        $totalPrice =
            $validated['ticket_quantity'] * $unitPrice;

        $ticket->update([
            'buyer_name' =>
                $validated['buyer_name'],

            'phone' =>
                $validated['phone'],

            'ticket_quantity' =>
                $validated['ticket_quantity'],

            'total_price' =>
                $totalPrice,

            'payment_status' =>
                $validated['payment_status'],
        ]);

        return redirect()
            ->route('tickets.dashboard')
            ->with(
                'success',
                'Data transaksi berhasil diperbarui.'
            );
    }

    /**
     * Delete transaction.
     */
    public function destroy(
        TicketTransaction $ticket
    ): RedirectResponse {
        $ticket->delete();

        return redirect()
            ->route('tickets.dashboard')
            ->with(
                'success',
                'Transaksi berhasil dihapus.'
            );
    }
}