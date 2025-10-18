<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Session extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable  = [ 
        'trainer_id',
        'room_id',
        'simulator_id',
        'circuit_id',
        'vehicle_id',
        'start_time',
        'end_time',
        'start_date',
        'end_date',
        'fee',
        'capacity',
        'status',
        'type'
    ];
}
