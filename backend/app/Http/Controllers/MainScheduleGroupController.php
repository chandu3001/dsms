<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MainScheduleGroup;

use App\Models\MainSchedule;

use App\Http\Controllers\Waitinglist_Controller;

use Illuminate\Support\Facades\Validator;

use DB;

class MainScheduleGroupController extends Controller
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

            $data = MainScheduleGroup::where('school_id', $id)->where('name_en', 'LIKE', '%' . $query . '%')->latest()->paginate($perPage);

        } else {

            # code...
            $data = MainScheduleGroup::where('school_id', $id)->latest()->paginate($perPage);

        }


        if (count($data) > 0) {

            return response()->success([
                'errors' => false,
                'message' => 'Schedules available',
                'result' => $data,
            ], 200);

        } else {

            return response()->success([
                'errors' => true,
                'message' => 'No schedule available',
                'result' => $data,
            ], 503);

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

        $sessionData = [];
        $data = $request->all();

        if ($request->start_time == '') {
            $session_value = $request->sessions;
            // $data['start_time'] = $session_value[0]['start_time'];
            $first_session_id = $request->session_id[0];
            $data['start_time'] = $request->sessions[$first_session_id]['start_time'];
            $data['session_id'] = $request->session_id;
            // $data['start_time'] = date('Y-m-d H:i:s', strtotime('+30 minutes'));
            // $request->merge(['start_time', $data['start_time']]);
        }

        $validator = Validator::make($data, [
            // 'name' => 'required',
            'name_en' => 'required',
            'start_time' => 'required|after:now',
            'session_id' => 'required'
        ]);

        if ($validator->fails()) {
            $result = $validator->messages();
            return response()->validationError($result, 422);
        }

        $MScheduleGroup = MainScheduleGroup::create($data);
        foreach($request->session_id as $skey => $sid) {
            $session = $request->sessions[$sid] ?? [];
            
            if (isset($session['session_id'])) {
                $session_id = $session['session_id'];
            } else {
                $session_id = null;
            }

            if (isset($session['start_time'])) {
                $session_start_time = $session['start_time'];
            } else {
                $session_start_time = null;
            }

            if (isset($session['duration'])) {
                $time = new \DateTime($session_start_time);
                $time->add(new \DateInterval('PT'.$session['duration'].'M'));

                $end_time = $time->format('Y-m-d H:i:s');
                $session_end_time = $session['end_time'] ?? $end_time;
            } else {
                $session_end_time = null;
            }

            if (isset($session['reguler_trainer_id'])) {
                $reguler_trainer_id = json_encode([($session['reguler_trainer_id'])]);
            } else {
                $reguler_trainer_id = null;
            }

            if (isset($session['standby_trainer_id'])) {
                $standby_trainer_id = json_encode([($session['standby_trainer_id'])]);
            } else {
                $standby_trainer_id = null;
            }

            if (isset($session['standby_vehicle_id'])) {
                $standby_vehicle_id = json_encode([($session['standby_vehicle_id'])]);
            } else {
                $standby_vehicle_id = null;
            }

            if (isset($session['reguler_vehicle_id'])) {
                $reguler_vehicle_id = json_encode([($session['reguler_vehicle_id'])]);
            } else {
                $reguler_vehicle_id = null;
            }

            if (isset($session['circuit_id'])) {
                $circuit_id = json_encode([($session['circuit_id'])]);
            } else {
                $circuit_id = null;
            }

            if (isset($session['classroom_id'])) {
                $room_id = json_encode([($session['classroom_id'])]);
            } else {
                $room_id = null;
            }

            if (isset($session['simulator_id'])) {
                $simulator_id = json_encode([($session['simulator_id'])]);
            } else {
                $simulator_id = null;
            }

            $MSchedule = MainSchedule::create([
                'session_id' => $session_id,
                'group_id' => ($MScheduleGroup->id),
                'start_time' => $session_start_time,
                'end_time' => $session_end_time,
                'reguler_vehicle_id' => $reguler_vehicle_id,
                'standby_vehicle_id' => $standby_vehicle_id,
                'standby_trainer_id' => $standby_trainer_id,
                'reguler_trainer_id' => $reguler_trainer_id,
                'circuit_id' => $circuit_id,
                'simulator_id' => $simulator_id,
                'room_id' => $room_id,
                'legal_capacity' => ($request->legal_capacity),
                'session_capacity' => ($request->session_capacity),
                'weekends' => ($request->weekends),
                'school_id' => ($request->school_id)
            ]);

            array_push($sessionData, $MSchedule);
        }

        // Moving 
        if ($request->session_capacity) {
            $schedule_id = $MScheduleGroup->id;
            
            $wl_ids = DB::table('waiting_list')
                // ->leftJoin('active_waiting_list', 'active_waiting_list.waiting_list_id', '=', 'waiting_list.id')
                ->where('subscription_plan', $request->subscription_id)
                ->where('is_taken', 0)
                // ->where('active_waiting_list.is_published', 0)
                ->take($request->session_capacity)
                // ->groupBy('waiting_list.id')
                ->orderBy('id', 'asc')
                ->pluck('id');
            
            foreach($wl_ids as $wl_id) {
                // $count = DB::table('active_waiting_list')
                //     ->where('waiting_list_id',$wl_id)
                //     // ->where('schedule_group_id', $schedule_id)
                //     ->count();
                // if($count == 0) {
                    // DB::table('active_waiting_list')->insert([
                    //     "waiting_list_id" => (int)$wl_id ,
                    //     "schedule_group_id" => (int)$schedule_id,
                    //     "school_id" => (int)$request->school_id,
                    //     "awl_status" => 1,
                    //     "is_confirmed" => 0,
                    //     "is_published" => 0,
                    //     "result" => 0,
                    //     "status" => 1,
                    //     "moved_to_batch" => 0,
                    // ]);

                    // DB::table('waiting_list')->where('id', $wl_id)->update([
                    //     "moved_to_AWL"=> 1,
                    // ]);
                    DB::table('waiting_list')->where('id', $wl_id)->update([
                        "is_taken"=> 1,
                    ]);
                // }
            }
        }

        return response()->success([
            'success' => 'success',
            'message' => 'Schedule Added Successfully',
            'data' => $sessionData
        ], 200);

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function unpublish_Schedule($schedule_group_id)
    {
        $table = DB::table('student_schedules')->where('schedule_id',$schedule_group_id)->update(["is_published"=>0]);
        return response()->success([
            'success' => 'success',
            'message' => 'Schedule Unpublished Successfully',
        ], 200);
    } 
    public function show($id)
    {

        $data = MainScheduleGroup::find($id);

        $sessionData = MainSchedule::where('group_id', $id)->get();

        $data->sessions = $sessionData;

        if (!empty($data)) {

            return response()->success([
                'success' => 'sucess',
                'message' => 'Schedule Detail Information',
                'result' => $data,
            ], 200);

        } else {

            return response()->success([
                'success' => 'false',
                'message' => 'Not Available this Schedule Information',
            ], 200);
        }

    }



    public function show_sessions($schedule_id, $session_id)
    {
        $data = MainScheduleGroup::find($schedule_id);

        $sessionData = MainSchedule::where('group_id', $schedule_id)->where('session_id', $session_id)->get();

        //print_R($sessionData);die;
        $reguler_vehicle_id = json_decode($sessionData[0]->reguler_vehicle_id);

        $standby_vehicle_id = json_decode($sessionData[0]->standby_vehicle_id);

        $standby_trainer_id = json_decode($sessionData[0]->standby_trainer_id);

        $reguler_trainer_id = json_decode($sessionData[0]->reguler_trainer_id);

        $circuit_id = json_decode($sessionData[0]->circuit_id);

        $simulator_id = json_decode($sessionData[0]->simulator_id);

        $room_id = json_decode($sessionData[0]->room_id);


        $sessionData[0]->reguler_vehicle_id = $reguler_vehicle_id;

        $sessionData[0]->standby_vehicle_id = $standby_vehicle_id;

        $sessionData[0]->standby_trainer_id = $standby_trainer_id;

        $sessionData[0]->reguler_trainer_id = $reguler_trainer_id;

        $sessionData[0]->circuit_id = $circuit_id;

        $sessionData[0]->simulator_id = $simulator_id;

        $sessionData[0]->room_id = $room_id;

        $data->sessions = $sessionData;

        if (!empty($data)) {

            return response()->success([
                'success' => 'sucess',
                'message' => 'Schedule Detail Information',
                'result' => $data,
            ], 200);

        } else {

            return response()->success([
                'success' => 'false',
                'message' => 'Not Available this Schedule Information',



            ], 200);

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



    /* public function update(Request $request, $id)
    {
    $find = MainScheduleGroup::find($request->id);
    $data = $request->all();
    $Update = $find->update($data);
    return response()->success([
    'success' => 'success',
    'message'=>'Schedule Update Successfully',
    ],200);
    }*/



    public function update(Request $request, $id)
    {



        $find = MainSchedule::find($request->id);



        $data = $request->all();



        $Update = $find->update($data);



        return response()->success([
            'success' => 'success',
            'message' => 'Schedule Update Successfully',



        ], 200);



    }











    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */



    public function destroy($id)
    {

        $findMSG = MainScheduleGroup::find($id);

        // DB::enableQueryLog();
        // $findMSs = MainSchedule::where('group_id', $id)->get();
        // $query = DB::getQueryLog();
        //     return $query;
        // foreach ($findMSs as $ms) {

        //     $datams = $ms->delete();

        // }

        if ($findMSG) { 
            
            $schedule = DB::table('main_schedule_groups')
                ->leftJoin('main_schedules', 'main_schedules.group_id', '=', 'main_schedule_groups.id')
                ->where('main_schedule_groups.id', $findMSG->id)
                ->first();
            $scheduleCapcity = $schedule->session_capacity ?? 0;
            
            
           $wl_ids =  DB::table('waiting_list')
                ->where('subscription_plan', $findMSG->subscription_id)
                ->where('is_taken', 1)
                ->take($scheduleCapcity)
                ->orderBy('id', 'desc')
                ->pluck('id');
            
            if ($wl_ids) {
                DB::table('waiting_list')
                    ->whereIn('id', $wl_ids)
                    ->update([
                        'is_taken' => 0
                    ]);

                DB::table('active_waiting_list')
                    ->where('schedule_group_id', $findMSG->id)
                    ->whereIn('waiting_list_id', $wl_ids)
                    ->delete();
            }

            // Delete schedule
            MainSchedule::where('group_id', $id)->get();
            //Delete schedule group
            MainScheduleGroup::find($id)->delete();

            return response()->success([
                'success' => 'success',
                'message' => 'Schedule Deleted Successfully',
            ], 200);

        } else {

            return response()->success([
                'success' => 'false',
                'message' => 'Schedule Data not Available here',
            ], 200);

        }

    }







    public function available(Request $request, $school_id)
    {



        $circuitData = [];



        $simulatorData = [];



        $roomData = [];



        $standby_vehicle_Data = [];

        $reguler_vehicle_Data = [];

        $standby_trainer_Data = [];

        $reguler_trainer_Data = [];







        $schedules = DB::table('main_schedules')->where('school_id', $school_id)->get();



        $compStartTime = \Carbon\Carbon::parse($request->startTime)->format('y-m-d h:i');



        $compEndTime = \Carbon\Carbon::parse($request->endTime)->format('y-m-d h:i');







        foreach ($schedules as $schedule) {



            $start = \Carbon\Carbon::parse($schedule->start_time)->format('y-m-d h:i');



            $end = \Carbon\Carbon::parse($schedule->end_time)->format('y-m-d h:i');







            // info([$compStartTime, $compEndTime, $start, $end, $compStartTime > $start && $compEndTime, $end || $compStartTime < $start && $compEndTime > $start, $compStartTime < $end && $compEndTime > $end]);











            if ($compStartTime > $start && $compEndTime < $end || $compStartTime < $start && $compEndTime > $start || $compStartTime < $end && $compEndTime > $end) {



                array_push($circuitData, ($schedule->circuit_id));



                array_push($simulatorData, ($schedule->simulator_id));



                array_push($roomData, ($schedule->room_id));



                array_push($standby_vehicle_Data, ($schedule->standby_vehicle_id));



                array_push($reguler_vehicle_Data, ($schedule->reguler_vehicle_id));



                array_push($standby_trainer_Data, ($schedule->standby_trainer_id));



                array_push($reguler_trainer_Data, ($schedule->reguler_trainer_id));



            }



        }







        return response()->success([
            'circuit' => $circuitData,
            'simulator' => $simulatorData,
            'room' => $roomData,
            'standby_vehicle' => $standby_vehicle_Data,
            'reguler_vehicle' => $reguler_vehicle_Data,
            'standby_trainer' => $standby_trainer_Data,
            'reguler_trainer' => $reguler_trainer_Data,



        ], 200);



    }



    public function updateStatus(Request $request, $id)
    {

        $findMSG = MainScheduleGroup::find($id);
        $status = $request->status;
        
        if (!empty($findMSG)) {
            
            DB::table('main_schedule_groups')
                ->where('id', $id)
                ->update(['status' => $status ]);
            
            $findMSG1 = MainScheduleGroup::find($id);
        
            if ($findMSG1->is_waiting_list_created == 0) {

                if ($findMSG1->status == 1) {

                    $Waitinglist_Controller = new Waitinglist_Controller;

                    $demo = $Waitinglist_Controller->Trigger_waitingList($id);

                    return response()->success([
                        'success' => 'success',
                        'message' => 'Schedule status updated',
                        'result' => $findMSG1
                    ], 200);

                } else {

                    return response()->success([
                        'success' => 'success',
                        'message' => 'Schedule status updated',
                        'result' => $findMSG,
                    ], 200);

                }

            }

            //   return response()->success([



            //                 'success' => 'success',



            //                 'message'=>'Schedule status updated',



            //                 'result' => $findMSG, 



            //             ],200);





        } else {



            return response()->success([
                'success' => 'false',
                'message' => 'No schedule available',



            ], 422);



        }



    }



    public function get_schedule_type()
    {



        $result = DB::table('schedule_type')->get();



        return response()->success([
            'success' => 'success',
            'message' => 'Data Fetched',
            'result' => $result,



        ], 200);

    }



}