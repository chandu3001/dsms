<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'preschedule_id',
        'student_per_session',
        'book',
        'num_of_sessions',
        'trainer_mode',
        'allowed_num_of_session_per_day_per_student',
        'repeat_num_of_days',
        'available_trainers',
        'backup_trainers',
        'available_vehicles',
        'backup_vahicles',
        'employee_type',
        'school_id',
    ];
}
