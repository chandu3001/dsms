<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Allocate;
use Illuminate\Support\Facades\Validator;

class AllocateController extends Controller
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

            $data = Allocate::where('id','LIKE','%'.$query.'%')->latest()->paginate($perPage);
        }else {
            # code...
            $data = Allocate::latest()->paginate($perPage);
        }


        if(count($data) > 0){
            return response()->success([
                'success' => 'success',
                'message'=>'Allocate Data List',
                'result' => $data,  
            ],200);
        }else{
            return response()->success([
                'success' => 'success',
                'message'=>'Allocate Data Not Available in Database',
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
        $org = Allocate::create($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Allocate Added Successfully',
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
        $data = Allocate::find($id);
        if(!empty($data)){
            return response()->success([
                'success' => 'sucess',
                'message'=>'Allocate Detail Information',
                'result' => $data,  
              ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Not Available this Allocate Information',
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
        $find = Allocate::find($request->id);
        $data = $request->all();
        $Update = $find->update($data);
        return response()->success([
            'success' => 'success',
            'message'=>'Allocate Update Successfully',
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
        $find = Allocate::find($id);

        if($find){
            $data = Allocate::find($id)->delete();
            return response()->success([
                'success' => 'success',
                'message'=>'Allocate Deleted Successfully',
            ],200);
        }else{
            return response()->success([
                'success' => 'false',
                'message'=>'Allocate Data not Available here',
            ],200);
        }
    }
}
