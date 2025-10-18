<?php

namespace App\Http\Controllers\SchoolAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MediaFiles;
use App\Models\SchoolSetting;

class SettingsController extends Controller
{
    //
    public function school_settings(Request $request){
        
        $validator = Validator::make($request->all(), [
            'about_us_image' => 'mimes:png,jpg,jpeg|max:3000'
        ]);
         
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }
        
        $get_school = SchoolSetting::find($request->setting_id);
        if(!empty($get_school)){
            $gal_imgs = $get_school->gallery_images;
            $about_img = $get_school->about_us_image;

            if($request->hasFile('gallery_image')){
                if(!empty($get_school->gallery_images)){
                    $gal_images = explode(",",$get_school->gallery_images);
                    foreach($gal_images as $m => $img){
                        $get_images = MediaFiles::find($img);
                        $get_images->delete();
                    }
                }
                $img_ids = [];
                $image_gallery = $_FILES['gallery_image']['tmp_name'];
                foreach($image_gallery as $m => $gal){
                    if(!empty($gal)){
                        $upload_img = file_get_contents($gal);
                        $media_file = new MediaFiles;
                        $media_file->file_upload = $upload_img;
                        $media_file->save();
                        $img_ids[] = $media_file->id;
                    }
                }
                $gal_imgs = implode(",",$img_ids);
            }
            
            if($request->hasFile('about_us_image')){
                if(!empty($get_school->about_us_image)){
                    $abt_img = explode(",",$get_school->about_us_image);
                    $get_image = MediaFiles::find($abt_img);
                    $get_image->delete();
                }
                $aboutimg = $_FILES['about_us_image']['tmp_name'];
                $upload_abt_img = file_get_contents($aboutimg);
                $mediafile = new MediaFiles;
                $mediafile->file_upload = $upload_abt_img;
                $mediafile->save();
                $about_img = $mediafile->id;
            }
            
            $get_school->school_id = $request->school_id;
            $get_school->web_url = $request->web_url;
            $get_school->school_name = $request->school_name;
            $get_school->contact_no = $request->contact_no;
            $get_school->location = $request->location;
            $get_school->description = $request->description;
            $get_school->about_us_content = $request->about_us_content;
            $get_school->read_more_url = $request->read_more_url;
            $get_school->gallery_images = $gal_imgs;
            $get_school->about_us_image = $about_img;
            $get_school->save();
    
        }else{
            $gal_imgs = '';
            $about_img = '';
            if($request->hasFile('gallery_image')){
                $img_ids = [];
                $image_gallery = $_FILES['gallery_image']['tmp_name'];
                foreach($image_gallery as $m => $gal){
                    if(!empty($gal)){
                        $upload_img = file_get_contents($gal);
                        $media_file = new MediaFiles;
                        $media_file->file_upload = $upload_img;
                        $media_file->save();
                        $img_ids[] = $media_file->id;
                    }
                }
                $gal_imgs = implode(",",$img_ids);
            }
            if($request->hasFile('about_us_image')){
                $about_img = $_FILES['about_us_image']['tmp_name'];
                $upload_abt_img = file_get_contents($about_img);
                $mediafile = new MediaFiles;
                $mediafile->file_upload = $upload_abt_img;
                $mediafile->save();
                $about_img = $mediafile->id;
            }
            $get_school = new SchoolSetting;
            $get_school->school_id = $request->school_id;
            $get_school->web_url = $request->web_url;
            $get_school->school_name = $request->school_name;
            $get_school->contact_no = $request->contact_no;
            $get_school->location = $request->location;
            $get_school->description = $request->description;
            $get_school->about_us_content = $request->about_us_content;
            $get_school->read_more_url = $request->read_more_url;
            $get_school->gallery_images = $gal_imgs;
            $get_school->about_us_image = $about_img;
            $get_school->save();
        }
        $con = "data:image/png;base64,";
        if(!empty($get_school->gallery_images)){
            $imgs = [];
            $galimgs = explode(",",$get_school->gallery_images);
            foreach($galimgs as $img){
               $mediaimgs =  MediaFiles::find($img);
               $imgs[] = $con.base64_encode($mediaimgs->file_upload);
            }
            $get_school->gal_imgs = $imgs;
        }
        if(!empty($get_school->about_us_image)){
            $abt_imgs =  MediaFiles::find($get_school->about_us_image);
            $abtimg = $con.base64_encode($abt_imgs->file_upload);
            $get_school->about_img = $abtimg;
        }
        return response()->success([
                          'success' => 'success',
                          'message'=>'Added successfully',
                          'result' => $get_school
                        ],200);
         
    }

}
