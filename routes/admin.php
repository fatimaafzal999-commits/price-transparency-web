<?php

use Illuminate\Support\Facades\Route;

// OTR - one time route
Route::get('admin/config.app', 'InitController@createConfigApp');
Route::post('registerAdminUser', 'InitController@registerAdminUserOnLocal')->name('registerAdminUser');

Route::get('verify-email/{id}', 'InitController@verifyEmail')->name('verifyEmail');
Route::post('/verify-password', 'InitController@verifyPassword')->name('verify-password');
Route::post('change-password', 'Auth\LoginController@changePassword')->name('changePassword');
Route::get('resend-activation-email', 'InitController@resendActivationEmail');
Route::get('resend-invite-email', 'InitController@resendInviteEmail');
Route::get('verify/resend', 'TwoFactorController@resend')->name('verify.resend');
Route::resource('verify', 'TwoFactorController')->only(['index', 'store']);


Route::namespace('Admin')
    ->name('admin.')
    ->prefix('{role}')
    ->middleware(['auth', 'role:administrator|agent', '2FA', 'RouteDecider', 'password_expired'])
    ->group(function() {

    Route::get('dashboard', 'HomeController@index')->name('dashboard');

    Route::prefix('user')->name('user.')->group(function(){
        Route::get('/', 'UserController@index')->name('index');
        Route::get('/create', 'UserController@create')->name('create');
        Route::get('/edit/{id}', 'UserController@edit')->name('edit');
        Route::get('/delete/{id}', 'UserController@delete')->name('delete');

        Route::post('/submit', 'UserController@submit')->name('submit');
        Route::post('/update', 'UserController@update')->name('update');

        Route::get('status/{userId}/{status}', 'UserController@changeStatus')->name('status');
    });

    Route::get('agents', 'UserController@agents');


    /**
     * Roles CRUD
     */
    Route::prefix('role')->name('role.')->group(function(){

        // Route::get('/', 'RoleController@index')->name('index');
        Route::get('create', 'RoleController@create')->name('create');
        Route::get('edit/{id}', 'RoleController@edit')->name('edit');
        Route::get('delete/{id}', 'RoleController@delete')->name('delete');

        Route::post('submit', 'RoleController@submit')->name('submit');
        Route::post('update', 'RoleController@update')->name('update');


    });

    /**
     * Permissions CRUD
     */
    Route::prefix('permission')->name('permission.')->group(function(){

        Route::get('/', 'PermissionController@index')->name('index');
        Route::get('create', 'PermissionController@create')->name('create');
        Route::get('edit/{id}', 'PermissionController@edit')->name('edit');
        Route::get('delete/{id}', 'PermissionController@delete')->name('delete');

        Route::post('submit', 'PermissionController@submit')->name('submit');
        Route::post('update', 'PermissionController@update')->name('update');

    });


    /**
     * Help Hotline CRUD
     */
    Route::prefix('help-hotline')->name('help-hotline.')->group(function(){

        Route::get('ajax', 'HelpHotlineController@indexAjax')->name('ajax');
        Route::get('ajax/assigned', 'HelpHotlineController@ajaxAssignedByAdmin')->name('ajax-assigned');
        Route::middleware('role:agent')->get('assigned', 'HelpHotlineController@indexAssignedByAdmin')->name('assigned');
        Route::post('assigned', 'HelpHotlineController@assignToAgent')->name('assign');
        Route::get('find/{id}', 'HelpHotlineController@find')->name('find');


        Route::post('ajax/search', 'HelpHotlineController@ajaxSearch')->name('ajax-search');

        Route::post('update', 'HelpHotlineController@update')->name('update');
        Route::get('status/{status}/{helpId}', 'HelpHotlineController@changeStatus')->name('change-status');
        Route::get('/{agent?}', 'HelpHotlineController@index')->name('index');

    });


});
