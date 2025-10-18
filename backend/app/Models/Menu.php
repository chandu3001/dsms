<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'menu';
    protected $fillable = [
        'school_id',
        'menu_array'
    ];
    protected $casts = [
        'menu_array' => 'array',
    ];
  
   

//     public function getImageAttribute($value)
// {
//     return asset('storage/'.$value);
   
// }
}
