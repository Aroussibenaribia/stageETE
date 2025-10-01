<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LawyerUnavailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'lawyer_id',
        'date',
        'start_time',
        'end_time',
        'type', // 'rest' or 'unavailable'
        'reason',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }
}
