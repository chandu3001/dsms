<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\MainSchedule;

use Illuminate\Support\Facades\Validator;

use DB;



class MainScheduleController extends Controller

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

            $data = MainSchedule::where('school_id', $id)->where('name_english','LIKE','%'.$query.'%')->latest()->paginate($perPage);



        }else {

            # code...

            $data = MainSchedule::where('school_id',$id)->latest()->paginate($perPage);

        }





        if(count($data) > 0){

            return response()->success([

                'success' => 'success',

                'message'=>'PreSchedule Data List',

                'result' => $data,  

            ],200);

        }else{

            return response()->success([

                'success' => 'success',

                'message'=>'PreSchedule Data Not Available in Database',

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

        $org = MainSchedule::create($data);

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

        $data = MainSchedule::find($id);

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

        $find = MainSchedule::find($request->id);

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

        $find = MainSchedule::find($id);



        if($find){

            $data = MainSchedule::find($id)->delete();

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



    public function available(Request $request, $school_id)

    {

        $circuitData = [];

        $simulatorData = [];

        $roomData = [];

        $trainerData = [];

        $vehicleData = [];



        $schedules = DB::table('main_schedules')->where('school_id',$school_id)->get();

        $compStartTime = \Carbon\Carbon::parse($request->startTime)->format('y-m-d h:i');

        $compEndTime = \Carbon\Carbon::parse($request->endTime)->format('y-m-d h:i');



        foreach($schedules as $schedule) {

            $start = \Carbon\Carbon::parse($schedule->start_time)->format('y-m-d h:i');

            $end = \Carbon\Carbon::parse($schedule->end_time)->format('y-m-d h:i');



            // info([$compStartTime, $compEndTime, $start, $end, $compStartTime > $start && $compEndTime, $end || $compStartTime < $start && $compEndTime > $start, $compStartTime < $end && $compEndTime > $end]);

            



            if($compStartTime > $start && $compEndTime <  $end || $compStartTime < $start && $compEndTime > $start || $compStartTime < $end && $compEndTime > $end) {

                array_push($circuitData, ($schedule->circuit_id));

                array_push($simulatorData, ($schedule->simulator_id));

                array_push($roomData, ($schedule->room_id));

                array_push($trainerData, ($schedule->trainer_id));

                array_push($vehicleData, ($schedule->vehicle_id));

            }

        }



        return response()->success([

            'circuit' => $circuitData,

            'simulator' => $simulatorData,

            'room' => $roomData,

            'trainer' => $trainerData,

            'vehicle' => $vehicleData,

          ],200);

    }



    // public function resourceList(Request $request, $school_id) {



    //     $trainerData = [];

        

    //     $schedules = DB::table('main_schedules')->where('school_id',$school_id)->get();



    //     foreach($schedules as $schedule) {

    //         $trainer = DB::table('trainers')->where('id', ($schedule->trainer_id))->get();

    //         // $data = [

    //         //     "name" => ($trainer->name)

    //         // ];

    //         array_push($trainerData, $schedule);

    //     }



    //     return response()->success([

    //         'result' => $trainerData

    //     ],200);

    // }

}

