<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id', 'amount', 'payment_status',
        'payment_method', 'transaction_id', 'payment_date'
    ];
    
    protected $casts = [
        'payment_date' => 'date',
    ];
    
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}