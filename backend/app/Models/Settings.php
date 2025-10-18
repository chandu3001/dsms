<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
    protected $table = 'super_admin_core_settings';
    protected $guarded = [];

    public function update_core_settings($main_group,$sub_group,$add_data){
        $get_settings = Settings::where('groups',$main_group)->where('sub_groups',$sub_group)->get();
        $all_imgs = array();
        $allvalue = $add_data;
        $settingkeys = array_keys($allvalue);
        if(!$get_settings->isEmpty()){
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
        }
        return true;

    }

   public static  function get_settings_groups($main_group,$sub_group,$lang){
    //public   function get_settings_groups($main_group,$sub_group,$lang){
        $get_settings = Settings::where('groups',$main_group)->where('sub_groups',$sub_group)->get();
        $settings_ary = [];
        if(!$get_settings->isEmpty()){
            foreach ($get_settings as $s => $setting) {
                if (strpos($setting->settings_key,'image') !== false) {
                    if(!empty($setting->settings_value)){
                        $upload_img = MediaFiles::find($setting->settings_value);
                        // $con = "data:image/png;base64,";
                        // $img = base64_encode($upload_img['file_upload']);
                        // $settings_value = $con.$img;
                        if($upload_img['file_upload']){
                                $setting->settings_value = env('ASSET_URL').'/storage/'.$upload_img['file_upload'];
                        }else{
                                $setting->settings_value = '';
                        }
             
                    }else{
                        $setting->settings_value = '';
                    }
                }
                if($lang == 'en'){
                    $settings_ary[$setting->settings_key] = $setting->settings_value;
                }else{
                    $settings_ary[$setting->settings_key] = $setting->settings_arabic_value;
                }
                
            }
        }
        return $settings_ary;
    }


}
