<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable ,HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'schools_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    
    public function user_info_update($userinfo,$username='',$user_id='',$role_id){
    
        if(!empty($user_id)){
            $user = User::where('id',$user_id)->where('status',1)->first();
            if(empty($user)){
                return response()->error([
                      'error' => 'error',
                      'message'=>'Invalid Student data',
                      'result' => (Object) array(), 
                    ],404);
            }
        }else{
            $user = new User;
            $user->username = $username;
            $user->password = Hash::make($userinfo->phone);
        }
        $user->name = $userinfo->name;
        $user->arabic_name = $userinfo->arabic_name;
        $user->phone = $userinfo->phone;
        $user->gender = $userinfo->gender;
        $user->email = $userinfo->email;
        $user->nationality = $userinfo->nationality;
        $user->address = $userinfo->address;
        $user->dob = date('Y:m:d', strtotime($userinfo->dob));
        $user->save();

        if(empty($user_id)){
            $role = Role::find($role_id);
            $user->syncRoles($role);
        }
        return $user;
    }
    
    
    
}
