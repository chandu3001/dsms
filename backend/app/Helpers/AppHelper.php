<?php

use Carbon\Carbon;

use App\Models\LicenseType;
use App\Models\SubscriptionPlan;
use App\Models\SubLicenseLevelone;
use App\Models\SubLicenseLevelTwo;
use App\Models\SubLicenseLevelThree;
use App\Models\Settings;
use App\Models\SchoolSettings;
use App\Models\MediaFiles;

function settings_item($getParameter = NULL){   
    $settings = Settings::where('settings_key',$getParameter)->first();

    if(!empty($settings)){
        return $settings->settings_value;
    }else{
        return;
    }   
}

function cms_settings_item($getParameter = NULL,$id = NULL){   
    $settings = SchoolSettings::where('settings_key',$getParameter)->where('school_id',$id)->first();

    if(!empty($settings)){
        return $settings->settings_value;
    }else{
        return;
    }   
}


function settings_group_items($main_group,$sub_group){
    $get_settings = Settings::where('groups',$main_group)->where('sub_groups',$sub_group)->get();
    $settings_ary = [];
    if(!$get_settings->isEmpty()){
        foreach ($get_settings as $s => $setting) {
            if (strpos($setting->settings_key,'image') !== false) {
                if(!empty($setting->settings_value)){
                    $upload_img = MediaFiles::find($setting->settings_value);

                    // $con = "data:image/png;base64,";
                    // $img = base64_encode($upload_img->file_upload);
                    // $settings_value = $con.$img;
                    // $setting->settings_value = $settings_value;
                    $setting->settings_value = null;
                    if($upload_img->file_upload){
                       
                        $setting->settings_value = env('ASSET_URL').'/storage/'.$upload_img->file_upload;
                    }
                    
                }else{
                    $setting->settings_value = null;
                }
            }
            $settings_ary['en'][$setting->settings_key] = $setting->settings_value;
            $settings_ary['ar'][$setting->settings_key] = $setting->settings_arabic_value;
        }
    }

    return $settings_ary;
}

function cms_settings_group_items($main_group,$sub_group,$id){
    $get_settings = SchoolSettings::where('groups',$main_group)->where('sub_groups',$sub_group)->where('school_id',$id)->get();
    $settings_ary = [];
    if(!$get_settings->isEmpty()){
        foreach ($get_settings as $s => $setting) {
            if (strpos($setting->settings_key,'image') !== false) {
                if(!empty($setting->file_uploads)){
                    // $upload_img = MediaFiles::find($setting->settings_value);
                    // $con = "data:image/png;base64,";
                    // $img = base64_encode($setting->file_uploads);
                    // $settings_value = $con.$img;
                    // $setting->file_uploads = $settings_value;
                    $setting->file_uploads = env('ASSET_URL').'/storage/'.$setting->file_uploads;
                }
                else{
                    $setting->settings_value = ''; 
                    $setting->file_uploads = '';
                }

            }
           
            
            
            
            
            else{
                $settings_ary['en'][$setting->settings_key] = $setting->settings_value;
                $settings_ary['ar'][$setting->settings_key] = $setting->settings_arabic_value;
            
            }

          
           
            $settings_ary['en']=$setting; 
            $settings_ary['ar']=$setting;
            $id = $setting->school_id;
        }
    }

    return $settings_ary;
}

function settings_group_items_by_lang($main_group,$sub_group,$lang){
    $get_settings = Settings::where('groups',$main_group)->where('sub_groups',$sub_group)->get();
    $settings_ary = [];
    if(!$get_settings->isEmpty()){
        foreach ($get_settings as $s => $setting) {
            // if (strpos($setting->settings_key,'image') !== false) {
            //     if(!empty($setting->settings_value)){
            //         $setting->settings_value = url('/public/uploads/settings/'.$setting->settings_value);
            //     }else{
            //         $setting->settings_value = '';
            //     }
            // }
            if (strpos($setting->settings_key,'image') !== false) {
                if(!empty($setting->settings_value)){
                    $upload_img = MediaFiles::find($setting->settings_value);
                    $con = "data:image/png;base64,";
                    // $img = base64_encode($upload_img->file_upload);
                    // $settings_value = $con.$img;
                    // $setting->settings_value = $settings_value;
                    $setting->settings_value = env('ASSET_URL').'/storage/'.$upload_img->file_upload;
                }else{
                    $setting->settings_value = '';
                }
            }
            if($lang == 'en'){
                $settings_ary[$lang][$setting->settings_key] = $setting->settings_value;
            }else{
               $settings_ary[$lang][$setting->settings_key] = $setting->settings_arabic_value; 
            }
            
        }
    }

    return $settings_ary;
}


function cms_settings_group_items_by_lang($main_group,$sub_group,$lang,$id){
    $get_settings = SchoolSettings::where('groups',$main_group)->where('sub_groups',$sub_group)->where('school_id',$id)->get();
    
    $settings_ary = [];
    if(!$get_settings->isEmpty()){
      
        foreach ($get_settings as $s => $setting) {
            if (strpos($setting->settings_key,'image') !== false) {
                if(!empty($setting->settings_value)){
                    $setting->settings_value = url('/public/uploads/settings/'.$setting->settings_value);
                }else{
                    $setting->settings_value = '';
                }
            }
            if($lang == 'en'){
                $settings_ary[$lang][$setting->settings_key] = $setting->settings_value;
            }else{ 
               $settings_ary[$lang][$setting->settings_key] = $setting->settings_arabic_value; 
            }
            
        }
    }

    return $settings_ary;
}



function get_settings_image($getParameter = NULL){
    $settings = Settings::where('settings_key',$getParameter)->first();
    if(!empty($settings)){
        if(!empty($settings->settings_value)){
            $settings->settings_value = url('/public/uploads/settings/'.$settings->settings_value);
            return $settings->settings_value;
        }

    }else{
        return;
    }
}



function is_super_admin(){
    if(!auth()->check()) return false;
    if(auth()->user()->hasPermissionTo('super_admin_dashboard_access')) return true;
    return false;
}

function is_school_admin(){ 
    if(!auth()->check()) return false;
    if(auth()->user()->hasPermissionTo('school_admin_dashboard_access')) return true;
    return false;  
}

function school_tabs_license_types($license_id){
    $obj= new LicenseType();
    $get_sub_license = $obj->school_category_licenses($license_id);
    $get_sub_lv_one = '';
    $get_sub_lv_two = '';
    $get_sub_lv_three = '';
    $get_subscription = '';
 
    if(!empty($get_sub_license)){
        $get_sub_lv_one = (new SubLicenseLevelone)->getsublicenselv_one($get_sub_license[0]->id);
    }else{
        $get_subscription = (new SubscriptionPlan)->get_plans('license_type_id',$license_id);
    }
    

    if(!empty($get_sub_lv_one)){
        $get_sub_lv_two = (new SubLicenseLevelTwo)->getsublicenselv_two($get_sub_lv_one[0]->id);
    }else{
        if(!empty($get_sub_license)){
            $get_subscription = (new SubscriptionPlan)->get_plans('sub_license_id',$get_sub_license[0]->id);
        }
    }

    if(!empty($get_sub_lv_two)){
        $get_sub_lv_three = (new SubLicenseLevelThree)->getsublicenselv_three($get_sub_lv_two[0]->id);
    }else{
        if(!empty($get_sub_lv_one)){
            $get_subscription = (new SubscriptionPlan)->get_plans('sub_license_lv1_id',$get_sub_lv_one[0]->id);
        }
    }

    if(!empty($get_sub_lv_three)){
        $get_subscription = (new SubscriptionPlan)->get_plans('sub_license_lv3_id',$get_sub_lv_three[0]->id);
    }else{
        if(!empty($get_sub_lv_two)){
            $get_subscription = (new SubscriptionPlan)->get_plans('sub_license_lv2_id',$get_sub_lv_two[0]->id);
        }
    }
    
    $license_ary[0]['label'] = 'Sub Licenses';
    $license_ary[0]['key'] = 'sub_license';
    $license_ary[0]['data'] = $get_sub_license;
    
    $license_ary[1]['label'] = 'Sub Licenses Level 1';
    $license_ary[1]['key'] = 'sub_license_lv1';
    $license_ary[1]['data'] = $get_sub_lv_one;
    
    $license_ary[2]['label'] = 'Sub Licenses Level 2';
    $license_ary[2]['key'] = 'sub_license_lv2';
    $license_ary[2]['data'] = $get_sub_lv_two;
    
    $license_ary[3]['label'] = 'Sub Licenses Level 3';
    $license_ary[3]['key'] = 'sub_license_lv3';
    $license_ary[3]['data'] = $get_sub_lv_three;
    
    $license_ary[4]['label'] = 'Subscription Plans';
    $license_ary[4]['key'] = 'sub_plans';
    $license_ary[4]['data'] = $get_subscription;
    
    return $license_ary;
}

function sub_license_level($license_id){

    $get_sub_license = '';
    $get_sub_lv_one = '';
    $get_sub_lv_two = '';
    $get_sub_lv_three = '';
    $get_subscription = '';

    $get_sub_lv_one = SubLicenseLevelone::getsublicenselv_one($license_id);
    if(empty($get_sub_lv_one)){
        $get_subscription = SubscriptionPlan::get_plans('sub_license_id',$license_id);
    }

    if(!empty($get_sub_lv_one)){
        $get_sub_lv_two = SubLicenseLevelTwo::getsublicenselv_two($get_sub_lv_one[0]->id);
    }

    if(!empty($get_sub_lv_two)){
        $get_sub_lv_three = SubLicenseLevelThree::getsublicenselv_three($get_sub_lv_two[0]->id);
    }else{
        if(!empty($get_sub_lv_one)){
            $get_subscription = SubscriptionPlan::get_plans('sub_license_lv1_id',$get_sub_lv_one[0]->id);
        }
    }

    if(!empty($get_sub_lv_three)){
        $get_subscription = SubscriptionPlan::get_plans('sub_license_lv3_id',$get_sub_lv_three[0]->id);
    }else{
        if(!empty($get_sub_lv_two)){
            $get_subscription = SubscriptionPlan::get_plans('sub_license_lv2_id',$get_sub_lv_two[0]->id);
        }
    }
    
    $license_ary[0]['label'] = 'Sub Licenses Level 1';
    $license_ary[0]['key'] = 'sub_license_lv1';
    $license_ary[0]['data'] = $get_sub_lv_one;
    
    $license_ary[1]['label'] = 'Sub Licenses Level 2';
    $license_ary[1]['key'] = 'sub_license_lv2';
    $license_ary[1]['data'] = $get_sub_lv_two;
    
    $license_ary[2]['label'] = 'Sub Licenses Level 3';
    $license_ary[2]['key'] = 'sub_license_lv3';
    $license_ary[2]['data'] = $get_sub_lv_three;
    
    $license_ary[3]['label'] = 'Subscription Plans';
    $license_ary[3]['key'] = 'sub_plans';
    $license_ary[3]['data'] = $get_subscription;
    
    return $license_ary;

}

function license_types_level_1($license_id){

    $get_sub_lv_two = SubLicenseLevelTwo::getsublicenselv_two($license_id);
    $get_sub_license = [];
    $get_sub_lv_one = [];
    if(!empty($get_sub_lv_two)){
        $get_sub_lv_three = SubLicenseLevelThree::getsublicenselv_three($get_sub_lv_two[0]->id);
    }else{
        $get_subscription = SubscriptionPlan::get_plans('sub_license_lv1_id',$get_sub_lv_one[0]->id);
    }

    if(!empty($get_sub_lv_three)){
        $get_subscription = SubscriptionPlan::get_plans('sub_license_lv3_id',$get_sub_lv_three[0]->id);
    }else{
        if(!empty($get_sub_lv_two)){
            $get_subscription = SubscriptionPlan::get_plans('sub_license_lv2_id',$get_sub_lv_two[0]->id);
        }
    }
    
    $license_ary[0]['label'] = 'Sub Licenses Level 2';
    $license_ary[0]['key'] = 'sub_license_lv2';
    $license_ary[0]['data'] = $get_sub_lv_two;
    
    $license_ary[1]['label'] = 'Sub Licenses Level 3';
    $license_ary[1]['key'] = 'sub_license_lv3';
    $license_ary[1]['data'] = $get_sub_lv_three;
    
    $license_ary[2]['label'] = 'Subscription Plans';
    $license_ary[2]['key'] = 'sub_plans';
    $license_ary[2]['data'] = $get_subscription;
    
    return $license_ary;

}

function license_types_level_2($license_id){

    $get_sub_lv_three = SubLicenseLevelThree::getsublicenselv_three($license_id);
    $get_sub_license = [];
    $get_sub_lv_one = [];
    $get_sub_lv_two = [];

    if(!empty($get_sub_lv_three)){
        $get_subscription = SubscriptionPlan::get_plans('sub_license_lv3_id',$get_sub_lv_three[0]->id);
    }else{
        if(!empty($get_sub_lv_two)){
            $get_subscription = SubscriptionPlan::get_plans('sub_license_lv2_id',$get_sub_lv_two[0]->id);
        }
    }

    $license_ary[0]['label'] = 'Sub Licenses Level 3';
    $license_ary[0]['key'] = 'sub_license_lv3';
    $license_ary[0]['data'] = $get_sub_lv_three;
    
    $license_ary[1]['label'] = 'Subscription Plans';
    $license_ary[1]['key'] = 'sub_plans';
    $license_ary[1]['data'] = $get_subscription;
    
    return $license_ary;
}

function license_types_level_3($license_id){

    $get_sub_lv_three = SubLicenseLevelThree::getsublicenselv_three($license_id);
    $get_sub_license = [];
    $get_sub_lv_one = [];
    $get_sub_lv_two = [];

    $get_subscription = SubscriptionPlan::get_plans('sub_license_lv3_id',$license_id);

    
    $license_ary[0]['label'] = 'Subscription Plans';
    $license_ary[0]['key'] = 'sub_plans';
    $license_ary[0]['data'] = $get_subscription;
    
    return $license_ary;
}