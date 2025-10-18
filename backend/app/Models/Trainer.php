<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;
    protected $fillable = [
        'name_english',
        'name_arabic',
        'email',
        'phone',
        'family_name_english',
        'gender',
        'user_name',
        'nationality',
        'password',
        'certifications',
        'date_of_birth',
        'employee_type',
        'age',
        'school_id',
        'trainer_type',
        'working_timing',
        'speciality',
        'outdoor_training',
        'extra_hours',
    ];
}
