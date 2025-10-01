<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LawyerAvailability;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'lawyer_id',
        'availability_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function availability()
    {
        return $this->belongsTo(LawyerAvailability::class, 'availability_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
