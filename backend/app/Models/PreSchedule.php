<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_english',
        'name_arabic',
        'subscription_id',
        'component_id',
        'schedule_type',
        'status',
        'date',
        'legal_capacity',
        'avoided_days',
        'school_id'
    ];
}
