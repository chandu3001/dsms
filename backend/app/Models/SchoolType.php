<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SchoolType extends Model
{
    use HasFactory;
    protected $table = 'school_type';
    protected $guarded = [];

}
