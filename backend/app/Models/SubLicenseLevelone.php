<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\LicenseType;


class SubLicenseLevelone extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'sublicense_level_one';

 public function getImageAttribute($value)
    {
        return asset('storage/'.$value);
       
    }
    public function getsublicenselv_one($license_id){
        $get_license = SubLicenseLevelone::where('license_type_id',$license_id)->orderBy('id','asc')->get();

        if(!$get_license->isEmpty()){
            foreach ($get_license as $key => $license) {
                // if(!empty($license->image)){
                //      $img = base64_encode($license->image);
                //     $con = "data:image/png;base64,";
                //     $get_license[$key]->image = $con.$img;
                //     // $get_license[$key]->image = base64_encode($license->image);
                // }else{
                //     $get_license[$key]->image = '';
                // }
                $get_license[$key]->type = 'sub_license_lv1';
                
            }
            return $get_license;
        }else{
            return;
        }

    }
    
    public function main_license(){
        $get_license = LicenseType::where('id',$this->license_type_id)->first();
        if(!empty($get_license)){
            return $get_license->name;
        }else{
            return;
        }
    }
    
    

}
