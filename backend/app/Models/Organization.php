<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;
    protected $fillable  = [ 
        'group_name_english',
        'group_name_arabic',
        'group_url',
        'group_admin_name',
        'group_admin_email',
        'password',
    ];
}
