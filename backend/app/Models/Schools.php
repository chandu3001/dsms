<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schools extends Model
{
    use HasFactory, SoftDeletes;

//  protected $appends = ['json_images'];
    protected $guarded = [];
 
     public function user(){
        return  $this->hasOne('\App\User','schools_id','id');
    }
    
     public function getImageAttribute($value)
    {
        return asset('storage/'.$value);
       
    }
    // public function setSchoolImagesAttribute($value)
    // { 
       
    //     $this->attributes['school_images'] = json_encode($value);       
    // }
    // public function getJsonImagesAttribute($value)
    // {  
    //     if(array_key_exists('school_images',$this->getAttributes())){
    //          return json_decode($this->getAttributes()['school_images']);
    //     }else{
    //          return null;
    //     };
       
    
    // }
    // public function getSchoolImagesAttribute($value)
    // {
    //     $img_array = array();
    //     $images = json_decode($value);
    //     if($images){
    //     $img_array['main_image'] = asset('storage/'.$images->main_image);
    //     foreach($images->sub_images as $key=>$item){
    //         $img_array['sub_images'][$key] = asset('storage/'.$item);
    //     }
    //     return $img_array;   
    //     }else{
    //         return null;
    //     }
       
    // }

}