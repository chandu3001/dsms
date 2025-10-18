<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RegistrationSettings extends Model
{
    use HasFactory;
    protected $table = 'registration_settings';
    protected $guarded = [];


}
