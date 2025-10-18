<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schools;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

use Hash;

class ProfileController extends Controller
{
  function school_profile($id)
  {
        $profile = Schools::select("schools.name", "schools.phone","schools.address","schools.country_id", "schools.city_id","schools.image","users.email")
        ->join("users", "users.schools_id", "schools.id")
        ->where("schools.id", $id)
        ->where("users.role", 2)->first();

        return response()->json(["status"=>true, "message" => "Profile Deatils", "data" => $profile], 200);
  }

  function super_admin_profile($id, User $user)
    {
        $data = $user::where("role", 1)->where("id", $id)->first();
        return response()->json(["status"=> true, "message" => "Profile Details", "data" => $data], 200);
    }

  function changePassword(Request $request)
  {
    $validate = Validator::make($request->all(),[
      "id" => "required|exists:users",
      "current_password" => "required",
      "new_password" => "required|confirmed",
    ]);

    if($validate->fails())
    {
        return response()->json(['status'=>false, 'message'=>$validate->messages()], 422);
    }
    $user = User::find($request->id);
    if(Hash::check($request->current_password, $user->password))
    {
        $user->password = Hash::make($request->new_password);
        $user->save();
        return response()->json(["status"=>true, "message" => "Successfully changed password"], 200);
    }
    else{
      return response()->json(["status"=>false, "message" => "Invalid current password"], 200);

    }
  }

  function update(Request $request)
  {
    $validate = Validator::make($request->all(),[
      "id" => "required|exists:schools",
    ]);

    if($validate->fails())
    {
        return response()->json(['status'=>false, 'message'=>$validate->messages()], 422);
    }

    $school = Schools::find($request->id);
    if($school)
    {
      $school->update($request->only("name", "phone", "address"));
      if($request->has("email"))
      {
        $user = User::where("schools_id", $request->id)
        ->where("role", 2)->first();
        $user->email = $request->email;
        $user->save();
      }
      return response()->json(["status"=>true, "message" => "Successfully Updated"], 200);
    }
    else
    {
      return response()->json(["status"=>false, "message" => "Invalid Id"], 200);

    }
    
  }

  function superadmin_profile_update(Request $request, User $user)
  {
    $validate = Validator::make($request->all(),[
      "id" => "required|exists:users",
    ]);

    if($validate->fails())
    {
        return response()->json(['status'=>false, 'message'=>$validate->messages()], 422);
    }

    $row = $user::find($request->id);

    if($row->role == 1)
    {
      try {
        User::where("id", $row->id)->update($request->except("id"));
        return response()->json(["status"=>true, "message"=> "Updated Successfully"], 200);
      } catch (\Throwable $th) {
        return response()->json(["status"=>false, "message"=> "Something went wrong, contact admin."], 200);
      }
    }
    else
    {
      return response()->json(["status"=>false, "message" => "You don't have update profile."], 200);
    }

  }

}
