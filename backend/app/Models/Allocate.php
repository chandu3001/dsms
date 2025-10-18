<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Allocate extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'schedule_id',
        'allocated_teacher',
        'teacher_start_session',
        'teacher_end_session',
        'teacher_allocated_date',
        'allocated_vehicles',
        'vehicle_start_session',
        'vehicle_end_session',
        'vehicle_allocated_date'
    ];
}
