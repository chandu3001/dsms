<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolSettings;
use App\Models\Cms_settings;
use App\Models\Menu;
use App\Models\MediaFiles;
use Validator;

class CMSController extends Controller
{
    
    public function cms_settings($modelID, $type, Request $request){
        if($type == 'school'){
          $cms_settings =  Cms_settings::whereModel_id($modelID)->where('type',$type)->first();
         //menu
          $list = Menu::whereSchool_id($modelID)->first();
           if($list){ 
     $array = json_decode($list->menu_array, true);
     $list->menu_array = $array;
           }
          $cms_settings['menu'] = $list;
        }
        return response()->success([
            'success' => 'sucess',
            'message'=>'cms list',
            'result' => $cms_settings
      ],200);
       
    }
    public function cms_settings_update($type, Request $request){
        if($type != 'school'){
            return response()->success([
                'success' => 'fail',
                'message'=>$type.' not Exist',
                'result' => (Object) array(), 
              ],200);
        }
        $cms_settings =  Cms_settings::whereModel_id(auth()->user()->schools_id)->where('type',$type)->first();
        if(!$cms_settings){
            $cms_settings =  new Cms_settings();
            $cms_settings->model_id = auth()->user()->schools_id;
            $cms_settings->type = $type;
           }
        if(isset($request->about_short_text)){
            $cms_settings->about_short_text = $request->about_short_text;
        }
        if(isset($request->fb_link)){
            $cms_settings->fb_link = $request->fb_link;
        }
        if(isset($request->youtube_link)){
            $cms_settings->youtube_link = $request->youtube_link;
        }
        if(isset($request->twitter_link)){
            $cms_settings->twitter_link = $request->twitter_link;
        }
        if(isset($request->insta_link)){
            $cms_settings->insta_link = $request->insta_link;
           
        }
        if($request->hasFile('logo')){
            $imageName = time().'.'.$request->logo->extension(); 
            $request->logo->storeAs('public/images', $imageName);
            $cms_settings->logo = 'images/'.$imageName;
            }
        $cms_settings->save();
        $cms_settings->menu = Menu::whereSchool_id(auth()->user()->schools_id)->get();
        return response()->success([
            'success' => 'sucess',
            'message'=>'cms list',
            'result' => $cms_settings
      ],200);
    }
    
    public function school_banner_settings(Request $request){
        
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'banner_title' => 'required',
            'school_id' => 'required',
            'banner_image' => 'required|mimes:png,jpg,jpeg|max:5120'
        ]);

        $id=$request->school_id;
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();

   
       
        $get_settings = SchoolSettings::update_core_settings('hhp_landing_page','banner',$add_data,$id,$request);

        $get_school = SchoolSettings::where('settings_key','banner_image')->where('school_id',$id)->first();
      
        if(strlen($get_school)>0){

            if($request->hasfile('banner_image')){
                $file = $request->banner_image;
                $school_img = file_get_contents($_FILES['banner_image']['tmp_name']);
                $get_school->file_uploads = $school_img;
            }
        $get_school->file_uploads = base64_encode($get_school->file_uploads);
        $get_school->save();

 			//  return true;

        }
        
        if($get_settings){
            $get_banner_settings = cms_settings_group_items('hhp_landing_page','banner',$id);
            



            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Banner settings updated',
                          'result' => $get_banner_settings
                    ],200);
            }else{
                return response()->error([
                        'error' => 'error',
                        'message'=>'error in update',
                        'result' => (Object) array(),
                        ],404);
            }

    

    }

    public function school_aboutus_settings(Request $request){

        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'school_id' => 'required',
            'about_title' => 'required',
            'about_us_image' => 'mimes:png,jpg,jpeg|max:5120'
        ]);
        $id=$request->school_id;
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
      
        $update_about_settings = SchoolSettings::update_core_settings('hhp_landing_page','about_us',$add_data,$id,$request);

        $get_school = SchoolSettings::where('settings_key','about_us_image')->where('school_id',$id)->first();
      
        if(strlen($get_school)>0){

            if($request->hasfile('about_us_image')){
                $file = $request->about_us_image;
                $school_img = file_get_contents($_FILES['about_us_image']['tmp_name']);
                $get_school->file_uploads = $school_img;
            }
        $get_school->file_uploads = base64_encode($get_school->file_uploads);
        $get_school->save();

 			//  return true;

        }

        if($update_about_settings){
            $get_about_settings = cms_settings_group_items('hhp_landing_page','about_us',$id);

            return response()->success([
                          'success' => 'sucess',
                          'message'=>'About Us settings updated',
                          'result' => $get_about_settings
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }



    }

    public function school_feature_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'school_id' => 'required',
            'feature_title' => 'required',
            'feature_image1' => 'mimes:png,jpg,jpeg|max:5120',
            'feature_image2' => 'mimes:png,jpg,jpeg|max:5120',
            'feature_image3' => 'mimes:png,jpg,jpeg|max:5120',
            'feature_image4' => 'mimes:png,jpg,jpeg|max:5120',
        ]);
        $id=$request->school_id;

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
      

        $update_feature_settings = SchoolSettings::update_core_settings('hhp_landing_page','feature',$add_data,$id,$request);

        $get_school1 = SchoolSettings::where('settings_key','feature_image1')->where('school_id',$id)->first();
        $get_school2 = SchoolSettings::where('settings_key','feature_image2')->where('school_id',$id)->first();
        $get_school3 = SchoolSettings::where('settings_key','feature_image3')->where('school_id',$id)->first();
        $get_school4 = SchoolSettings::where('settings_key','feature_image4')->where('school_id',$id)->first();
      
       // if(strlen($get_school1)>0){
            if(!empty($get_school1)){

            if($request->hasfile('feature_image1')){
                $file = $request->feature_image1;
                $school_img = file_get_contents($_FILES['feature_image1']['tmp_name']);
                $get_school1->file_uploads = $school_img;
            }
        $get_school1->file_uploads = base64_encode($get_school1->file_uploads);
        $get_school1->save();

        }

        if(!empty($get_school2)){

            if($request->hasfile('feature_image2')){
                $file = $request->feature_image2;
                $school_img = file_get_contents($_FILES['feature_image2']['tmp_name']);
                $get_school2->file_uploads = $school_img;
            }
        $get_school2->file_uploads = base64_encode($get_school2->file_uploads);
        $get_school2->save();

        }

        if(!empty($get_school3)){

            if($request->hasfile('feature_image3')){
                $file = $request->feature_image3;
                $school_img = file_get_contents($_FILES['feature_image3']['tmp_name']);
                $get_school3->file_uploads = $school_img;
            }
        $get_school3->file_uploads = base64_encode($get_school3->file_uploads);
        $get_school3->save();

        }

        if(!empty($get_school4)){

            if($request->hasfile('feature_image4')){
                $file = $request->feature_image4;
                $school_img = file_get_contents($_FILES['feature_image4']['tmp_name']);
                $get_school4->file_uploads = $school_img;
            }
        $get_school4->file_uploads = base64_encode($get_school4->file_uploads);
        $get_school4->save();

        }




        if($update_feature_settings){
            $get_feature_settings = cms_settings_group_items('hhp_landing_page','feature',$id);

            return response()->success([
                          'success' => 'sucess',
                          'message'=>'Feature settings updated',
                          'result' => $get_feature_settings
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }

    }


    public function school_news_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'news_title' => 'required',
            'school_id' => 'required',
            'content_image1' => 'mimes:png,jpg,jpeg|max:5120',
            'content_image2' => 'mimes:png,jpg,jpeg|max:5120'
        ]);

        $id=$request->school_id;
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $add_data = $request->all();

       

        $update_news_settings = SchoolSettings::update_core_settings('hhp_landing_page','news',$add_data,$id,$request);

        $get_school1 = SchoolSettings::where('settings_key','content_image1')->where('school_id',$id)->first();
        $get_school2 = SchoolSettings::where('settings_key','content_image2')->where('school_id',$id)->first();
      
        if(!empty($get_school1)){

            if($request->hasfile('content_image1')){
                $file = $request->content_image1;
                $school_img = file_get_contents($_FILES['content_image1']['tmp_name']);
                $get_school1->file_uploads = $school_img;
            }
        $get_school1->file_uploads = base64_encode($get_school1->file_uploads);
        $get_school1->save();


        }
        if(!empty($get_school2)){

            if($request->hasfile('content_image2')){
                $file = $request->banner_image;
                $school_img = file_get_contents($_FILES['content_image2']['tmp_name']);
                $get_school2->file_uploads = $school_img;
            }
        $get_school2->file_uploads = base64_encode($get_school2->file_uploads);
        $get_school2->save();


        }



        if($update_news_settings){
            $get_news_settings = cms_settings_group_items('hhp_landing_page','news',$id);

            return response()->success([
                          'success' => 'sucess',
                          'message'=>'News settings updated',
                          'result' => $get_news_settings
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }



    }

    public function school_testimonials(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'school_id' => 'required',
            'testimonial_title' => 'required',
        ]);
        $id=$request->school_id;

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        $update_testimonial_settings = SchoolSettings::update_core_settings('hhp_landing_page','testimonial',$add_data,$id,$request);

        if($update_testimonial_settings){
            $get_testimonials_settings = cms_settings_group_items('hhp_landing_page','testimonial',$id);

            return response()->success([
                          'success' => 'success',
                          'message'=>'Testimonials settings updated',
                          'result' => $get_testimonials_settings
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }
    }

    public function school_contactus_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'school_id' => 'required',
            'contact_title' => 'required',
        ]);

        $id=$request->school_id;

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        $update_contactus_settings = SchoolSettings::update_core_settings('hhp_landing_page','contact_us',$add_data,$id,$request);

        if($update_contactus_settings){
            $get_contact_settings = cms_settings_group_items('hhp_landing_page','contact_us',$id);

            return response()->success([
                          'success' => 'success',
                          'message'=>'Contact us settings updated',
                          'result' => $get_contact_settings
                    ],200);
        }else{
            return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }


    }

    public function school_subgroups_contents($sub_group,$lang,$id){
        if(strlen($sub_group)>0){
            if(empty($lang)){
                $lang = 'en';
            }
            $get_subgroup_settings = cms_settings_group_items_by_lang('hhp_landing_page',$sub_group,$lang,$id);


            if(!empty($get_subgroup_settings)){
            return response()->success([
                          'success' => 'success',
                          'message'=>'Settings found',
                          'result' => $get_subgroup_settings
                    ],200);}else{

                        return response()->success([
                            'error' => 'error',
                            'message'=>'Settings Not found',
                            'result' => null
                      ],200);

                    }
        }else{
           return response()->error([
                      'error' => 'error',
                      'message'=>'subgroup is empty',
                      'result' => null,
                    ],404);
        }

    }

    public function school_landing_page_contents($lang = null,$id=null){
        $home_settings = SchoolSettings::select('id','sub_groups')->where('groups','hhp_landing_page')
        ->where('school_id',$id)->groupBy('sub_groups')->orderBy('id','asc')->get();
        if(empty($lang)){
            $lang = 'en';
        }
        $settings_ary = [];
        foreach ($home_settings as $s => $setting) {
            $settings_ary[$setting->sub_groups] = SchoolSettings::get_settings_groups('hhp_landing_page',$setting->sub_groups,$lang,$id);
            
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



}
