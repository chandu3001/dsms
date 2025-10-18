<?php



namespace App\Http\Controllers\SchoolAdmin;



use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Testimonials;

use App\Models\MediaFiles;



use Validator;

use Illuminate\Support\Facades\Storage;



class TestimonialsController extends Controller

{

    /**

     * Display a listing of the resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function index(Request $request)

    {

        

        $list = Testimonials::whereSchool_id(auth()->user()->schools_id)->get();

        if($list){

            return response()->success([

            'success' => 'sucess',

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

    public function testimonials_id($id)

    {

        

        $list = Testimonials::whereSchool_id($id)->get();

        if($list){

            return response()->success([

            'success' => 'sucess',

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



    

    public function testimonials_hhp(Request $request)

    {

        

        $list = Testimonials::whereSchool_id(0)->get();

        if($list){

            return response()->success([

            'success' => 'sucess',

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

            'title' => 'required',

            'description' => 'required',

            'designation' => 'required',

            'image' => 'required|image|mimes:png,jpg,jpeg|max:5120',

       

        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

        $imageName = time().'.'.$request->image->extension(); 

        $request->image->storeAs('public/images', $imageName);





        $testimonial = new Testimonials();

        $testimonial->school_id = auth()->user()->schools_id;

        $testimonial->title = $request->title;

        $testimonial->description = $request->description;

        $testimonial->designation = $request->designation;

        $testimonial->image = 'images/'.$imageName;

        $testimonial->save();

        

        if($testimonial->wasRecentlyCreated){

            return response()->success([

                'success' => 'sucess',

                'message'=>'Testimonial added successfully',

                'result' => Testimonials::whereSchool_id(auth()->user()->schools_id)->get(), 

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

    

    $list = Testimonials::whereSchool_id(auth()->user()->schools_id)->whereId($id)->get();

    if($list){

        return response()->success([

        'success' => 'sucess',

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

            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:5120',

        ]);



        if($validator->fails()) {

            $messages = $validator->errors()->all();

            $msg = $messages[0];

            $data['msg'] = $msg;

            return response()->validationError($data, 422);

        }

       

        $testimonial = Testimonials::whereSchool_id(auth()->user()->schools_id)->whereId($id)->first();

       

        if(isset($request->title)){

            $testimonial->title = $request->title;

        }



        if(isset($request->description)){

            $testimonial->description = $request->description;

        }



        if(isset($request->designation)){

            $testimonial->designation = $request->designation;

        }



        if($request->hasFile('image')){

            Storage::delete('/public/'.$testimonial->image);

            $imageName = time().'.'.$request->image->extension(); 

            $request->image->storeAs('public/images', $imageName);

            $testimonial->image = 'images/'.$imageName;

        }

        

        $testimonial->save();

       

        if($testimonial->exists){

            return response()->success([

                'success' => 'sucess',

                'message'=>'Testimonial update successfully',

                'result' => Testimonials::whereSchool_id(auth()->user()->schools_id)->get(), 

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

        $testimonial = Testimonials::whereSchool_id(auth()->user()->schools_id)->whereId($id)->first();

        if($testimonial){

        Storage::delete('/public/'.$testimonial->image);

        $testimonial->delete();

        return response()->success([

            'success' => 'sucess',

            'message'=>'Testimonial Deleted successfully',

            'result' => Testimonials::whereSchool_id(auth()->user()->schools_id)->get(), 

          ],200);

        }

        else{

            return response()->success([

                'success' => 'fail',

                'message'=>'No Data Found',

                'result' => (Object) array(), 

              ],200);

         }

       

    }

}

