<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Circuit;
use Illuminate\Support\Facades\Validator;

class CircuitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id)
    {

        $perPage = $request->query('per_page', 10);

        if ($request->query('query')) {

            $query = ($request->query('query'));

            $data = Circuit::where('school_id', $id)->where('name','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            $data = Circuit::where('school_id', $id)->latest()->paginate($perPage);
        }


        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Data Not Available in Database',
                'result' => $data,
            ],503);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {

        $query = ($request->query('query'));

        $data = Circuit::where('name','LIKE','%'.$query.'%')->paginate(10);

        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Search Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Search Data Not Available in Database',
            ],503);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        
        
          $circuit_function = implode(",", $request->circuit_function);
         
        // print_r($circuit_function);die;
        
       
            # code...
           $data = $request->all();
            $circuit = new Circuit;
            $circuit->circuit_function=json_encode($circuit_function);
            $circuit->availability=$request->availability;
            $circuit->name=$request->name;
            $circuit->max_capacity=$request->max_capacity;
            $circuit->legal_capacity = $request->legal_capacity;
            $circuit->no_of_vehicles = $request->no_of_vehicles;
            $circuit->status = $request->status;
            $circuit->school_id = $request->school_id;
            
            $circuit->save();
            
            
            
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Added Successfully',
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
        $data = Circuit::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Circuit Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Circuit Information',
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
        $data = Circuit::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Circuit Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Circuit Information',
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

        $find = Circuit::find($request->id);
        
        
        $data  = $request->all();
        
        // added the code by robin on 01-10-2022 
        $circuit_function = implode(",", $request->circuit_function);
        
        
        $data['circuit_function'] =$circuit_function;
        
        $Update = $find->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Circuit Update Successfully',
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
        $find = Circuit::find($id);

        if($find){
            $data = Circuit::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Circuit Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Circuit Data not Available here',
            ],200);
        }
    }
}
