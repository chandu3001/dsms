<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Http\Request;



class Levels extends Model
{

    use HasFactory,SoftDeletes;

    protected $table = 'levels';

    protected $guarded = [];



}