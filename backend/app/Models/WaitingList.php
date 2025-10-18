<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Http\Request;



class WaitingList extends Model

{

    use HasFactory;

    protected $table = 'waiting_list';

    protected $guarded = [];



}

