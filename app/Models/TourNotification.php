<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourNotification extends Model
{
    protected $table = 'tour_notifications';

    protected $fillable = [
        'tour_guide_id',
        'payment_id',
        'destination_id',
        'tourist_name',
        'visit_date',
        'working_hours',
        'guide_fee',
        'message',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'guide_fee' => 'decimal:2',
            'is_read' => 'boolean',
        ];
    }

    public function tourGuide()
    {
        return $this->belongsTo(User::class, 'tour_guide_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
