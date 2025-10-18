<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LicenseType;
use App\Models\SubscriptionPlan;
use App\Models\SubLicenseLevelone;
use App\Models\SubLicenseLevelTwo;
use App\Models\SubLicenseLevelThree;
use App\Models\Settings;
use App\Models\Schools;
use App\Models\MediaFiles;
use App\Models\SchoolSetting;
use Validator;


class FrontendController extends Controller
{
    
    public function school_tabs_licenses(Request $request){

        $validator = Validator::make($request->all(), [
            'license_id' => 'required',
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $get_school_license_types = school_tabs_license_types($request->license_id);
        
        return response()->success([
                      'success' => 'sucess',
                      'message'=>'School licenses',
                      'result' => $get_school_license_types, 
                    ],200);

        
    }

    public function get_category_licenses(Request $request){
        $validator = Validator::make($request->all(), [
            'main_license_id' => 'required',
            'license_id' => 'required',
            'license_type' => 'required'
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        if($request->license_type == 'sub_license'){
            $get_school_license_types = sub_license_level($request->license_id);

        }elseif($request->license_type == 'sub_license_lv1'){
            $get_school_license_types = license_types_level_1($request->license_id);

        }elseif($request->license_type == 'sub_license_lv2'){
            $get_school_license_types = license_types_level_2($request->license_id);

        }elseif($request->license_type == 'sub_license_lv3'){
            $get_school_license_types = license_types_level_3($request->license_id);
        }

        return response()->success([
                      'success' => 'sucess',
                      'message'=>'School licenses',
                      'result' => $get_school_license_types, 
                    ],200);

    }
    
    public function hhp_landing_page_contents($lang = null){
        $home_settings = Settings::select('id','sub_groups')->where('groups','hhp_landing_page')->groupBy('sub_groups')->orderBy('id','asc')->get();
        if(empty($lang)){
            $lang = 'en';
        }
        $settings_ary = [];
        foreach ($home_settings as $s => $setting) {
            $settings_ary[$setting->sub_groups] = Settings::get_settings_groups('hhp_landing_page',$setting->sub_groups,$lang);
            
        }
     
        if(!$home_settings->isEmpty()){
            return response()->success([
                      'success' => 'sucess',
                      'message'=>'HHP landing page',
                      'result' => $settings_ary, 
                    ],200);

        }else{
             return response()->error([
                      'error' => 'error',
                      'message'=>'Not found',
                      'result' => (Object) array(), 
                    ],404);
        }


    }
    
    public function schools_list(Request $request){
        
       // $all_schools = Schools::where('status', '=', 1)->paginate(5);
       // $all_schools = Schools::where('status', '=', 1)->paginate();
         $all_schools = Schools::where('status', 1)->get();
        
        foreach($all_schools  as $s => $school){
            $all_schools[$s]->image = base64_encode($school->image);
        }
        
        if(count($all_schools) > 0){
            return response()->success([
                          'success' => 'success',
                          'message'=>'Schools list',
                          'result' => $all_schools
                        ],200);
        }else{
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
        
    }

    public function schools_list_all(Request $request){
        
        $all_schools = Schools::select('id','name')->where('status', '=',1)->get();
        
      
       
            return response()->success([
                          'success' => 'success',
                          'message'=>'Schools list',
                          'result' => $all_schools
                        ],200);
        
    }
    
    public function school_details($school_id,$lang = null){
        $school_info = SchoolSetting::where('school_id',$school_id)->first();
        if(empty($school_info)){
            return response()->error([
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
        $con = "data:image/png;base64,";
        if(!empty($school_info->gallery_images)){
            $imgs = [];
            $galimgs = explode(",",$school_info->gallery_images);
            foreach($galimgs as $img){
               $mediaimgs =  MediaFiles::find($img);
               $imgs[] = $con.base64_encode($mediaimgs->file_upload);
            }
            $school_info->gal_imgs = $imgs;
        }
        if(!empty($school_info->about_us_image)){
            $abt_imgs =  MediaFiles::find($school_info->about_us_image);
            $abtimg = $con.base64_encode($abt_imgs->file_upload);
            $school_info->about_img = $abtimg;
        }
        
        return response()->success([
                          'success' => 'success',
                          'message'=>'School Details',
                          'result' => $school_info
                        ],200);
        
    }

}
