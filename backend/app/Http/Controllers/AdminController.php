<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');
        $this->middleware(['auth','permission:super_admin_dashboard_access']);
    }

    public function checkPermission($permission = false)
    {
        if ($permission) {
            
            if (!Auth::id() or !Auth::user()->hasPermissionTo($permission)) {
           
                 return response()->error(
                   [
                       'error' => 'true',
                       'result' => (Object) array(), 
                       'message' => 'Not Authorized'
                   ], 403);
            }
        }
    }

    public function hasPermission($permission)
    {
        return Auth::user()->hasPermissionTo($permission);
    }

}