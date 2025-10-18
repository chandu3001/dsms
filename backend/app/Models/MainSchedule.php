<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'group_id',
        'start_time',
        'end_time',
        'reguler_trainer_id',
        'standby_trainer_id',
        'standby_vehicle_id',
        'reguler_vehicle_id',
        'circuit_id',
        'simulator_id',
        'room_id',
        'legal_capacity',
        'session_capacity',
        'weekends',
        'school_id'
    ];
}
