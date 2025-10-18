<?php



namespace App\Http\Controllers\SchoolAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\CommunicationMode;

use App\Models\ComponentMap;

use App\Models\TrainingMode;

use App\Models\Errors;

use App\Models\PaymentInvoices; 

use Illuminate\Support\Facades\DB;








use App\Models\MediaFiles;



use Validator;

use Illuminate\Support\Facades\Storage;



class PaymentInvoicesController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index($school_id)

    {
      
        $list = DB::table('subscription_payments')
        ->select('subscription_payments.id as id','students.first_name_english as name','students.family_name_english as family_name','subscription_plans.name as plan',
        'subscription_plans.school_id as school_id','a.name as license_type','b.name as sub_license_type','students.id_number',
        'sublicense_level_one.name as sub1','sublicense_level_two.name as sub2','sublicense_level_three.name as sub3',
        'subscription_payments.amount as amount','subscription_payments.pay_status')
        ->leftJoin('subscription_plans','subscription_plans.id','subscription_payments.subscription_id')
        ->leftJoin('levels','levels.id','subscription_plans.level_id')
        ->leftJoin('students','students.id','subscription_payments.student_id')
        ->leftJoin('waiting_list','waiting_list.id','subscription_payments.waiting_list_id')
        ->leftJoin('license_types as a','a.id','subscription_plans.license_type_id')
        ->leftJoin('license_types as b','b.id','subscription_plans.sub_license_id')
        ->leftJoin('sublicense_level_one','sublicense_level_one.id','subscription_plans.sub_license_lv1_id')
        ->leftJoin('sublicense_level_two','sublicense_level_two.id','subscription_plans.sub_license_lv2_id')
        ->leftJoin('sublicense_level_three','sublicense_level_three.id','subscription_plans.sub_license_lv3_id')
        ->where('subscription_plans.school_id',$school_id)
        ->get();

        if($list){

            return response()->success([

            'success' => 'success',

            'message'=>'Data Found',

            'result' => $list

      ],200);

      }

		else{

			return response()->success([

				'success' => 'fail',

				'message'=>'No Data Found',

				'result' => $list

		  ],200);

		}

    }

    

    

     /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function invoices($id)

    {

        

        $list = PaymentInvoices::where('school_id',$id)->get();

        

        //print_r($list);die;

       

        if($list){

            return response()->success([

            'success' => 'success',

            'message'=>'Data Found',

            'result' => $list

      ],200);

      }

		else{

			return response()->success([

				'success' => 'fail',

				'message'=>'No Data Found',

				'result' => $list

		  ],200);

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

            'invoice_id' => 'required|unique:payment_invoices,invoice_id',

                'name' => 'required',

            'plan' =>'required',

            'license_type'=> 'required',

            'sub_license_type'=> 'required',

            'sub1'=> 'required',

            'sub2'=> 'required',

            'sub3'=> 'required',

            'amount'=> 'required',

            'status'=> 'required',



        ]);

		

	//	print_r($request->fields);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        } 



        $invoice = new PaymentInvoices();

        $invoice->invoice_id = $request->invoice_id;

        $invoice->name = $request->name;

        $invoice->plan = $request->plan;

        $invoice->license_type = $request->license_type;

        $invoice->sub_license_type = $request->sub_license_type;

        $invoice->sub1 = $request->sub1;

        $invoice->sub2 = $request->sub2;

        $invoice->sub3 = $request->sub3;

        

        $invoice->save();

        

        if($invoice->wasRecentlyCreated){

            return response()->success([

                'success' => 'success',

                'message'=>'Invoice  added successfully',

                'result' => PaymentInvoices::all(), 

              ],200);

         }

         else{

            return response()->success([

                'success' => 'fail',

                'message'=>'somthing went wrong',

                'result' => (Object) array(), 

              ],200);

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

    

		$list = PaymentInvoices::where("id",$id)->get();

		if($list){

			return response()->success([

			'success' => 'success',

			'message'=>'Data Found',

			'result' => $list

			],200);

			}

		else{

			return response()->success([

				'success' => 'fail',

				'message'=>'No Data Found',

				'result' => $list

			],200);

			}

    }

    

      public function editdetails($id)

    {

    

		$list = PaymentInvoices::where("id",$id)->first();

		if($list){

			return response()->success([

			'success' => 'success',

			'message'=>'Data Found',

			'result' => $list

			],200);

			}

		else{

			return response()->success([

				'success' => 'fail',

				'message'=>'No Data Found',

				'result' => $list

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

        $validator = Validator::make($request->all(), [

            'invoice_id' => 'required|unique:payment_invoices,invoice_id',

            'name' => 'required',

            'plan' =>'required',

            'license_type'=> 'required',

            'sub_license_type'=> 'required',

            'sub1'=> 'required',

            'sub2'=> 'required',

            'sub3'=> 'required',

            'amount'=> 'required',

            'status'=> 'required',





        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

        $invoice = PaymentInvoices::whereId($id)->first();

       

        if(isset($request->invoice_id)){

            $invoice->invoice_id = $request->invoice_id;

            $invoice->name = $request->name;

            $invoice->plan = $request->plan;

            $invoice->license_type = $request->license_type;

            $invoice->sub_license_type = $request->sub_license_type;

            $invoice->sub1 = $request->sub1;

            $invoice->sub2 = $request->sub2;

            $invoice->sub3 = $request->sub3;

        }



        

        

        $invoice->save();

       

        if($invoice->exists){

            return response()->success([

                'success' => 'success',

                'message'=>'Invoice  updated successfully',

                'result' => PaymentInvoices::whereId($id)->get(), 

              ],200);

         }

         else{

            return response()->success([

                'success' => 'fail',

                'message'=>'somthing went wrong',

                'result' => (Object) array(), 

              ],200);

         }

    }



    /**

     * Remove the specified resource from storage.

     *

     * @param  int  $id

     * @return \Illuminate\Http\Response

     */

    public function destroy($id)

    {

        $invoice = PaymentInvoices::whereId($id)->first();

        if($invoice){

        $invoice->delete();

        return response()->success([

            'success' => 'success',

            'message'=>'Payment Invoice  Deleted successfully',

          ],200);

        }

        else{

            return response()->success([

                'success' => 'fail',

                'message'=>'No Data Found',

              ],200);

         }

       

    }

}

