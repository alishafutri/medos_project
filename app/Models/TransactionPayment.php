<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id', 'barcode', 'status', 'booked_date', 'paid_date'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
