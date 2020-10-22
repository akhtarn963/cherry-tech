<?php

Use App\User;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
}); */
Route::post('admin/login', 'API\UserController@admin_login');
Route::post('login', 'API\UserController@login');
//Route::post('register/super-admin', 'API\UserController@super_admin');
Route::post('register', 'API\UserController@register');
Route::post('register/company', 'API\UserController@register_company');


Route::group(['middleware' => 'auth:api'], function(){
Route::post('details', 'API\UserController@details');
Route::get('get/users/list', 'API\UserController@getRecords');
});

