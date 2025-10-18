<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ComponentMap extends Model
{
    use HasFactory;
    protected $table = 'component_mapping';
    protected $guarded = [];

}
