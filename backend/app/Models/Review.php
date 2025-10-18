<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $table = 'review';
    protected $fillable = [
        'school_id',
        'title',
        'description',
        'designation',
        'image'
    ];
    public function getImageAttribute($value)
{
    return asset('storage/'.$value);
   
}
}
