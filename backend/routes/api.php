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
    // Users/company data apis
    Route::post('details', 'API\UserController@details');
    Route::get('get/users/list', 'API\UserController@getRecords');
    Route::get('get/user/{id}', 'API\UserController@getUser');
    Route::post('update/user/{id}', 'API\UserController@updateUser');
    Route::get('delete/user/{id}', 'API\UserController@deleteUser');

    // sub-admin user data apis
    Route::post('add/sub-admin/user', 'API\UserController@addSubAdminUser');
    Route::get('get/sub-admin/users/list', 'API\UserController@getSubAdminUsers');

    // Cards data apis
   // Route::post('add/sub-admin/user', 'API\UserController@addSubAdminUser');
    Route::get('get/cards/list', 'API\CardController@getRecords');
});

