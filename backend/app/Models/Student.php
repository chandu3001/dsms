<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name_english',
        'first_name_arabic',
        'second_name_english',
        'second_name_arabic',
        'family_name_english',
        'family_name_arabic',
        'sex',
        'nationality',
        'id_type',
        'id_number',
        'province',
        'address',
        'phone',
        'email',
        'level',
        'date_of_birth',
        'sub_license',
        'license_type',
        'document',
    ];

    
}
