<?php

header("Cache-Control: no-cache, must-revalidate");
header('Access-Control-Allow-Origin:  *');
header('Access-Control-Allow-Methods:  POST, GET, OPTIONS, PUT, DELETE');


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cleared!";
});
Route::get('/', function () {
    return view('welcome');
});
Route::get('/storage-link', function () {
    Artisan::call('storage:link');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/testt', function () {
    return "Cleared!";
});
Route::get('/student_profile', [App\Http\Controllers\StudentController::class, 'student_profile'])->name('student_profile');
Route::get('/license_type_applied', [App\Http\Controllers\StudentController::class, 'license_type_applied'])->name('license_type_applied');
Route::get('/payment_details', [App\Http\Controllers\StudentController::class, 'payment_details'])->name('payment_details');
Route::get('/all_session_details', [App\Http\Controllers\StudentController::class, 'all_session_details'])->name('all_session_details');
Route::get('/sch_proposed_booked', [App\Http\Controllers\StudentController::class, 'sch_proposed_booked'])->name('sch_proposed_booked');
Route::get('/evalution_details', [App\Http\Controllers\StudentController::class, 'evalution_details'])->name('evalution_details');

Route::get('/reset-password/{token}', [App\Http\Controllers\SuperAdmin\SuperAdminController::class,'reset_password1'])
                ->middleware(['guest'])
                ->name('password.reset');
     
     /////new one
     Route::group(['namespace' => 'App', 'prefix'=>'app'], function () {



	Route::post('/getcategories', 'CategoriesController@getcategories');
     });


//Cache
