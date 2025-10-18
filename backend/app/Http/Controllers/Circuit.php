<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circuit extends Model
{
    use HasFactory;

    protected $fillable  = [ 
        'type',
        'avability',
        'name',
        'max_capacity',
        'legal_capacity',
        'no_of_vehicles',
        'circute_activation',
        'school_id',
        'status'
    ];
}
