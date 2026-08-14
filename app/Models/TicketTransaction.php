<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketTransaction extends Model
{
    protected $fillable = [
        'buyer_name',
        'phone',
        'ticket_quantity',
        'unit_price',
        'total_price',
        'payment_status',
        'created_by',
    ];

    protected $casts = [
        'ticket_quantity' => 'integer',
        'unit_price' => 'integer',
        'total_price' => 'integer',
    ];

    /**
     * User/petugas yang membuat transaksi.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}