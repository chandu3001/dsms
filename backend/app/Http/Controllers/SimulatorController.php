<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Response;
use App\Models\Simulator;
use Illuminate\Support\Facades\Validator;

class SimulatorController extends Controller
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

            $data = Simulator::where('brand','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Simulator::latest()->paginate($perPage);
        }


        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Simulator Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Simulator Data Not Available in Database',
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

        if(!(Simulator::where('simulator_id', '=', $request->simulator_id)->exists())) {
            $data = $request->all();
            $org = Simulator::create($data);
            return response()->success([
                'success' => 'success',
                'message'=>'Simulator Added Successfully',
                'data'=> $data
                ],200);
        } else {
            return Response::json(array(
                'code'      =>  422,
                'message'   =>  'Simulator ID is already exist'
            ), 404);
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
        $data = Simulator::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Simulator Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Simulator Information',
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
        $data = Simulator::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Simulator Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Simulator Information',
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

        $find = Simulator::find($request->id);
        $data = $request->all();
        $Update = $find->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Simulator Update Successfully',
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
        $find = Simulator::find($id);

        if($find){
            $data = Simulator::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Simulator Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Simulator Data not Available here',
            ],200);
        }
    }
}
