<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Schools;

class LicenseType extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'license_types';
    
     public function getImageAttribute($value)
    {
        return asset('storage/'.$value);
       
    }
    
    public function school_licenses($school_id){
        
        //$get_school_license = LicenseType::where('schools_id',$school_id)->whereNull('parent_id')->get();
    $get_school_license = LicenseType::where('deleted_status',0)->where('schools_id',$school_id)->whereNull('parent_id')->get();

        if(!$get_school_license->isEmpty()){
            // foreach($get_school_license as $m => $license){
            //     if(!empty($license->image)){
            //          $img = base64_encode($license->image);
            //         $con = "data:image/png;base64,";
            //         $get_school_license[$m]->image = $con.$img;
            //         // $get_school_license[$m]->image = base64_encode($license->image);
            //     }else{
            //         $get_school_license[$m]->image = '';
            //     }
            // }
            return $get_school_license;
        }else{
            return;
        }
        
    }

    public function school_category_licenses($license_id){
        $get_sub_license = LicenseType::where('parent_id',$license_id)->whereNotNull('parent_id')
                            ->orderBy('id','asc')->get();
        if(!$get_sub_license->isEmpty()){
            foreach($get_sub_license as $m => $license){
                // if(!empty($license->image)){
                //      $img = base64_encode($license->image);
                //     $con = "data:image/png;base64,";
                //     $get_sub_license[$m]->image = $con.$img;
                //     // $get_sub_license[$m]->image = base64_encode($license->image);
                // }else{
                //     $get_sub_license[$m]->image = '';
                // }
                $get_sub_license[$m]->type = 'sub_license';
                $get_sub_license[$m]->label = 'Sub License category';
            }
            return $get_sub_license;
        }else{
            return;
        }

    }
    





}
