<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Allocate;
use App\Models\Trainer;
use DB;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);

        if ($request->query('query')) {

            $query = ($request->query('query'));

            $data = Schedule::where('id','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Schedule::latest()->paginate($perPage);
        }


        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Schedule Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Schedule Data Not Available in Database',
                'result' => $data,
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
        # code...
        $data = $request->all();
        $org = Schedule::create($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Schedule Added Successfully',
          ],200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Schedule::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Schedule Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Schedule Information',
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
        //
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
        $find = Schedule::find($request->id);
        $data = $request->all();
        $Update = $find->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Schedule Update Successfully',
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
        $find = Schedule::find($id);

        if($find){
            $data = Schedule::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Schedule Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Schedule Data not Available here',
            ],200);
        }
    }

    public function trainer($id)
    {
        $data = Allocate::where('schedule_id',$id)->latest()->get();

        $trainers = [];

        foreach ($data as $item) {
            $trainer = Trainer::where('id',$item->allocated_teacher)->first();

            array_push($trainers,$trainer);
        }

        if(count($trainers) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Trainer Schedule Data List',
                'result' => $trainers,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Trainer Schedule Data Not Available in Database',
            ],503);
        }
    }

    public function vehicle($id)
    {
        $data = Allocate::where('schedule_id',$id)->latest()->get();

        $vehicles = [];

        foreach ($data as $item) {
            $vehicle = DB::table('vehicles')->where('id',$item->allocated_vehicles)->first();

            array_push($vehicles,$vehicle);
        }

        if(count($vehicles) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Vehicle Schedule Data List',
                'result' => $vehicles,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Vehicle Schedule Data Not Available in Database',
            ],503);
        }
    }

    public function room($school_id)
    {
        $data = DB::table('room_types')->where('school_id',$school_id)->latest()->get();


        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Room Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Room Data Not Available in Database',
            ],503);
        }
    }
}
