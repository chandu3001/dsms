<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\MediaFiles;
use Validator;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    
    public function hhp_banner_settings(Request $request){
        
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'banner_title' => 'required',
            //'banner_image' => 'mimes:png,jpg,jpeg|max:5120'
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();

        if($request->hasfile('banner_image')){
            
            if(!empty(settings_item('banner_image'))){
               $banner_img = MediaFiles::find(settings_item('banner_image'));
               if(!empty($banner_img)){
                   $banner_img->delete();
               }
            }
           
                $imageName = time().'.'.$request->banner_image->extension(); 
                $request->banner_image->storeAs('public/banner_image', $imageName);
                $bannerimg = 'banner_image/'.$imageName;
            
            // $bannerimg = file_get_contents($_FILES['banner_image']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $bannerimg;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['banner_image'] = $uploaded_img;
            
        }else{
            $add_data['banner_image'] = settings_item('banner_image');
        }
       
        $get_settings = Settings::update_core_settings('hhp_landing_page','banner',$add_data);
        if($get_settings){
            $get_banner_settings = settings_group_items('hhp_landing_page','banner');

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

    public function hhp_aboutus_settings(Request $request){

        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'about_title' => 'required',
          //  'about_us_image' => 'mimes:png,jpg,jpeg|max:5120'
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        if($request->hasfile('about_us_image')){
           if(!empty(settings_item('about_us_image'))){
               $abt_img = MediaFiles::find(settings_item('about_us_image'));
               if(!empty($abt_img)){
                   $abt_img->delete();
               }
            }

            $imageName = time().'.'.$request->about_us_image->extension(); 
                $request->about_us_image->storeAs('public/about_us_image', $imageName);
                $abtimg = 'about_us_image/'.$imageName;

            // $abtimg = file_get_contents($_FILES['about_us_image']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $abtimg;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['about_us_image'] = $uploaded_img;
        }else{
            $add_data['about_us_image'] = settings_item('about_us_image');
        }

        $update_about_settings = Settings::update_core_settings('hhp_landing_page','about_us',$add_data);

        if($update_about_settings){
            $get_about_settings = settings_group_items('hhp_landing_page','about_us');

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

    public function hhp_feature_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'feature_title' => 'required',
           // 'feature_image1' => 'mimes:png,jpg,jpeg|max:5120',
           // 'feature_image2' => 'mimes:png,jpg,jpeg|max:5120',
           // 'feature_image3' => 'mimes:png,jpg,jpeg|max:5120',
           // 'feature_image4' => 'mimes:png,jpg,jpeg|max:5120',
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        if($request->hasfile('feature_image1')){
            if(!empty(settings_item('feature_image1'))){
               $fea1_img = MediaFiles::find(settings_item('feature_image1'));
               if(!empty($fea1_img)){
                   $fea1_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->feature_image1->extension(); 
                $request->feature_image1->storeAs('public/feature_image', $imageName);
                $fea1img = 'feature_image/'.$imageName;
            // $fea1img = file_get_contents($_FILES['feature_image1']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $fea1img;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['feature_image1'] = $uploaded_img;
        }else{
            $add_data['feature_image1'] = settings_item('feature_image1');
        }

        if($request->hasfile('feature_image2')){
            if(!empty(settings_item('feature_image2'))){
               $fea2_img = MediaFiles::find(settings_item('feature_image2'));
               if(!empty($fea2_img)){
                   $fea2_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->feature_image2->extension(); 
                $request->feature_image2->storeAs('public/feature_image', $imageName);
                $fea2img = 'feature_image/'.$imageName;
            // $fea2img = file_get_contents($_FILES['feature_image2']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $fea2img;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['feature_image2'] = $uploaded_img;
            
        }else{
            $add_data['feature_image2'] = settings_item('feature_image2');
        }

        if($request->hasfile('feature_image3')){
            if(!empty(settings_item('feature_image3'))){
               $fea3_img = MediaFiles::find(settings_item('feature_image3'));
               if(!empty($fea3_img)){
                   $fea3_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->feature_image3->extension(); 
            $request->feature_image3->storeAs('public/feature_image', $imageName);
            $fea3img = 'feature_image/'.$imageName;
            // $fea3img = file_get_contents($_FILES['feature_image3']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $fea3img;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['feature_image3'] = $uploaded_img;
        }else{
            $add_data['feature_image3'] = settings_item('feature_image3');
        }

        if($request->hasfile('feature_image4')){
            if(!empty(settings_item('feature_image4'))){
               $fea4_img = MediaFiles::find(settings_item('feature_image4'));
               if(!empty($fea4_img)){
                   $fea4_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->feature_image4->extension(); 
            $request->feature_image4->storeAs('public/feature_image', $imageName);
            $fea4img = 'feature_image/'.$imageName;
            // $fea4img = file_get_contents($_FILES['feature_image4']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $fea4img;
            $mediafile->save();
            $uploaded_img = $mediafile->id;
            $add_data['feature_image4'] = $uploaded_img;
        }else{
            $add_data['feature_image4'] = settings_item('feature_image4');
        }

        $update_feature_settings = Settings::update_core_settings('hhp_landing_page','feature',$add_data);

        if($update_feature_settings){
            $get_feature_settings = settings_group_items('hhp_landing_page','feature');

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


    public function hhp_news_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'news_title' => 'required',
            //'content_image1' => 'mimes:png,jpg,jpeg|max:5120',
           // 'content_image2' => 'mimes:png,jpg,jpeg|max:5120'
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        $add_data = $request->all();

        if($request->hasfile('content_image1')){
            if(!empty(settings_item('content_image1'))){
               $con1_img = MediaFiles::find(settings_item('content_image1'));
               if(!empty($con1_img)){
                   $con1_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->content_image1->extension(); 
            $request->content_image1->storeAs('public/content_image', $imageName);
            $con1img = 'content_image/'.$imageName;

            // $con1img = file_get_contents($_FILES['content_image1']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $con1img;
            $mediafile->save();
       
            $uploaded_img = $mediafile->id;
            $add_data['content_image1'] = $uploaded_img;
        }else{
            $add_data['content_image1'] = settings_item('content_image1');
        }

        if($request->hasfile('content_image2')){
            if(!empty(settings_item('content_image2'))){
               $con2_img = MediaFiles::find(settings_item('content_image2'));
               if(!empty($con2_img)){
                   $con2_img->delete();
               }
            }
            $imageName = time().rand(10,100).'.'.$request->content_image2->extension(); 
            $request->content_image2->storeAs('public/content_image', $imageName);
            $con2img = 'content_image/'.$imageName;
            // $con2img = file_get_contents($_FILES['content_image2']['tmp_name']);
            $mediafile = new MediaFiles;
            $mediafile->file_upload = $con2img;
            $mediafile->save();
         
            $uploaded_img = $mediafile->id;
            $add_data['content_image2'] = $uploaded_img;
        }else{
            $add_data['content_image2'] = settings_item('content_image2');
        }

        $update_news_settings = Settings::update_core_settings('hhp_landing_page','news',$add_data);

        if($update_news_settings){
            $get_news_settings = settings_group_items('hhp_landing_page','news');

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

    public function hhp_testimonials(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'testimonial_title' => 'required',
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        $update_testimonial_settings = Settings::update_core_settings('hhp_landing_page','testimonial',$add_data);

        if($update_testimonial_settings){
            $get_testimonials_settings = settings_group_items('hhp_landing_page','testimonial');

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

    public function hhp_contactus_settings(Request $request){
        $validator = Validator::make($request->all(), [
            'lang' => 'required',
            'contact_title' => 'required',
        ]);

        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $add_data = $request->all();
        $update_contactus_settings = Settings::update_core_settings('hhp_landing_page','contact_us',$add_data);

        if($update_contactus_settings){
            $get_contact_settings = settings_group_items('hhp_landing_page','contact_us');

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

    public function get_subgroups_contents($sub_group,$lang){
        if(!empty($sub_group)){
            if(empty($lang)){
                $lang = 'en';
            }
            $get_subgroup_settings = settings_group_items_by_lang('hhp_landing_page',$sub_group,$lang);

            return response()->success([
                          'success' => 'success',
                          'message'=>'Settings found',
                          'result' => $get_subgroup_settings
                    ],200);
        }else{
           return response()->error([
                      'error' => 'error',
                      'message'=>'error in update',
                      'result' => (Object) array(),
                    ],404);
        }

    }

}
