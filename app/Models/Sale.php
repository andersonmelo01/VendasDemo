<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'client_id',
        'seller_id',
        'payment_method_id',
        'total_value',
        'sale_date',
        'status',
    ];

    protected $casts = [
        'total_value' => 'decimal:2',
        'sale_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function installments()
    {
        return $this->hasMany(Installment::class)->orderBy('installment_number');
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->installments
            ->where('status', 'paid')
            ->sum('value');
    }

    public function getOutstandingBalanceAttribute(): float
    {
        if ($this->status === 'cancelled') {
            return 0;
        }

        return (float) $this->installments
            ->where('status', '!=', 'paid')
            ->sum('value');
    }
}
