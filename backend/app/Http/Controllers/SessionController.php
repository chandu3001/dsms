<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Session;
use Illuminate\Support\Facades\Validator;

class SessionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Session::latest()->get();

        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Session Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Session Data Not Available in Database',
            ],503);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trainer_id' => 'required',
            'room_id' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'fee' => 'required',
            'capacity' => 'required',
            'type' => 'required',

        ]);

           
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $query = Session::where('trainer_id',$request->trainer_id)->where('room_id',$request->room_id)->where('start_date','>=',$request->start_date)->where('end_date','<=',$request->end_date)->where('start_time','>=',$request->start_time)->where('end_time','<=',$request->end_time)->first();

        if (!$query) {
            # code...
            $data = $request->all();
            $org = Session::create($data);
            return response()->success([
                'success' => 'success',
                'message'=>'Session Added Successfully',
              ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Session Data Already Exist in Database',
            ],404);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Session::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Session Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Session Information',
              ],200);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Session::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Session Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Session Information',
              ],200);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'trainer_id' => 'required',
            'room_id' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'fee' => 'required',
            'capacity' => 'required',
            'type' => 'required',
        ]);

           
        if($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $find = Session::find($request->id);
        $data = $request->all();
        $Update = $find->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Session Update Successfully',
          ],200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $find = Session::find($id);

        if($find){
            $data = Session::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Session Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Session Data not Available here',
            ],200);
        }
    }
}
