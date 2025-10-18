<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SchoolSettings extends Model
{
    use HasFactory;
    protected $table = 'school_admin_core_settings';
    protected $guarded = [];

    public function update_core_settings($main_group,$sub_group,$add_data,$school_id,$request){
        $get_settings = SchoolSettings::where('groups',$main_group)->where('sub_groups',$sub_group)->where('school_id',$school_id)->get();

       
        $all_imgs = array();
        $allvalue = $add_data;
        $settingkeys = array_keys($allvalue);
        if(!$get_settings->isEmpty()){//not empty
           // echo 1; die;
            foreach ($get_settings as $set => $setting) { 
                if(in_array($setting->settings_key, $settingkeys)){
                    if($add_data['lang'] == 'en'){
                        $setting->settings_value = $add_data[$setting->settings_key];
                    }else{
                        $setting->settings_arabic_value = $add_data[$setting->settings_key];
                    }
                    $setting->save();
                }
            }
           
        }else{ 
          
            foreach ($add_data as $key => $value) {
                $settings_data = array(
                    'groups' => $main_group , 
                    'sub_groups' => $sub_group, 
                    'school_id' => $school_id, 
                    'settings_key' => $key, 
                    'settings_value' => $value,                          
                );


           
             SchoolSettings::create($settings_data);
            
            
        }
    } 
        
        // $get_school = SchoolSettings::where('settings_key','banner_image')->where('school_id',$school_id)->first();
      
        // if(strlen($get_school)>0){

        //     if($request->hasfile('banner_image')){
        //         $file = $request->banner_image;
        //         $school_img = file_get_contents($_FILES['banner_image']['tmp_name']);
        //         $get_school->file_uploads = $school_img;
        //     }
        // $get_school->file_uploads = base64_encode($get_school->file_uploads);
        // $get_school->save();

 		// 	 return true;

        // }
        


        return true;

}

    public function get_settings_groups($main_group,$sub_group,$lang,$id){
        
        $get_settings = SchoolSettings::where('groups',$main_group)->where('sub_groups',$sub_group)->where('school_id',$id)->get();
        
        $settings_ary = [];
        if(!$get_settings->isEmpty()){
            foreach ($get_settings as $s => $setting) {
                if (strpos($setting->settings_key,'image') !== false) {
                    if(!empty($setting->file_uploads)){
                        // $upload_img = MediaFiles::find($setting->settings_value);
                        $con = "data:image/png;base64,";
                        $img = base64_encode($setting->file_uploads);
                        $settings_value = $con.$img;
                        $setting->file_uploads = $settings_value;
                    }else{
                        $setting->settings_value = '';
                    }
                }
                if($lang == 'en'){
                    $settings_ary[$setting->settings_key] = $setting->settings_value;
                }else{
                    $settings_ary[$setting->settings_key] = $setting->settings_arabic_value;
                }

                $settings_ary['en']=$setting; 
                $settings_ary['ar']=$setting;
                $id = $setting->school_id;
                
            }
        }
        return $settings_ary;
    }


}
