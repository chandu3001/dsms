<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Countries;
use App\Models\Cities;

class CommonController extends Controller
{
    //

    public function country_list()
    {
        $get_countries = Countries::all();
        if(!$get_countries->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $get_countries,   
                  ],200);

        }else{
            return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);

        }
        
    }

    public function get_cities($id){
   
        $city = Cities::where('country_id',$id)->get();
        if(!$city->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $city,   
                  ],200);
        }else{
            return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 200);
        }
    }
    
    public function get_province(){
   
        $province = Cities::All();
        if(!$province->isEmpty()){
            return response()->success([
                      'success' => 'success',
                      'message'=>'List found',
                      'result' => $province,   
                  ],200);
        }else{
            return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Found'
                   ], 404);
        }
    }
    
}
