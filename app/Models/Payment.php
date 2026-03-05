<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'destination_id',
        'amount',
        'tour_guide_fee',
        'total',
        'status',
        'payment_method',
        'payment_proof',
        'visit_date',
        'num_visitors',
        'notes',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'tour_guide_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'visit_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    public static function generateInvoice(): string
    {
        return 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
