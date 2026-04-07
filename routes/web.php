<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', 'PageController@home')->name('homepage');
Route::get('health-check', 'HealthCheckController@index');
Route::get('refresh-captcha', 'InitController@refreshCaptcha')->name('refreshCaptcha');

Route::resource('clinics', 'ClinicController');
Route::resource('doctors', 'DoctorController');
Route::resource('procedures', 'ProcedureController');
Route::get('search', 'ProcedureController@index');
Route::get('procedures-details/{id}', 'ProcedureController@procedureDetail');
Route::get('procedures-by-id/{id}', 'ProcedureController@getProcedureDetailsById');
Route::get('cities/{state}', 'ProcedureController@getStateCities');

Route::get('cpt-category/{parentId}', 'PageController@getCptCategoryChilds');

Route::get('get-procedure-comparison-list/{id}', 'ProcedureController@getProcedureComparison');
Route::post('procedure/radius', 'ProcedureController@procedureList');
Route::get('doctor/hospitals/{id}', 'DoctorController@doctorHospitals');
//    Route::post('procedure/radius/{procedure}/{lat}/{lng}/{radius}/{city}', 'ProcedureController@procedureList');
Route::get('clinic-doctor-popup/{id}', 'ClinicController@clinicDoctorsPopup');
Route::get('faqs', 'PageController@faqs');
Route::get('about-us', 'PageController@aboutUs');
Route::get('privacy-policy', 'PageController@privacyPolicy');
Route::get('terms-of-use', 'PageController@termsofUse');

Route::prefix('clinic')->name('cli.')->group(function() {
    Route::get('doctors/{id}', 'ClinicController@doctorsList');
    Route::get('procedures/{id}/{page?}', 'ClinicController@getClinicProcedures');
    Route::post('procedures/{id}', 'ClinicController@getClinicProceduresTypeAhead');
    Route::get('doctors/list/{id}', 'ClinicController@seeAll');

    //ajax
    Route::post('procedures', 'ClinicController@getClinicProceduresByQuery')->name('pro.q');
});

Route::post('medication-list', 'MedicationController@medicationList')->name('medication.list');
Route::get('medication/find/{id}', 'MedicationController@findMedication')->name('medication.find');

Route::get('insurance-data', 'ProcedureController@getInsuranceData');

Route::prefix('elasticsearch')->name('elasticsearch.')->group(function() {
    Route::post('cdm/suggestion', 'PageController@cdmSuggestion');
    Route::prefix('hospital')->group(function() {
        Route::post('suggestion', 'HospitalController@hospitalSuggestion');
        Route::post('get', 'HospitalController@hospitalList')->name('hospitals');
        Route::get('find/{id}', 'HospitalController@find');
    });
    /**
     * Procedure Listing
     */
    Route::post('procedure', 'ProcedureController@getProceduresAjaxList')->name('procedures');
    Route::post('geo-box-hospitals', 'ProcedureController@geoBoxHospitals')->name('geo-box-hospitals');
});

/**
 * Doctor Routes
 */
Route::prefix('doctor')
        ->name('dr.')
        ->group(function() {

    Route::post('list', 'DoctorController@getListAjax')->name('list');
});

Route::middleware(['auth'])->group(function() {
    Route::resource('verify', 'TwoFactorController')->only(['index', 'store']);
});

Route::middleware(['auth', '2FA'])->group(function() {
    Route::get('password/change', 'ExpiredPasswordController@index')
        ->name('password.expired');
    Route::post('password/post_expired', 'ExpiredPasswordController@submit')
        ->name('password.post_expired');

});

// Authenticated Route
Route::group(['middleware' => ['auth', 'role:patient', '2FA', 'password_expired']], function() {



    Route::prefix('my-files')->name('mf.')->group(function() {
        Route::get('/', 'HelpHotlineController@myFiles')->name('index');
        Route::get('file/{id}', 'HelpHotlineController@getFileName')->name('file-name');
        Route::post('rename', 'HelpHotlineController@rename')->name('rename');
        Route::post('save', 'HelpHotlineController@saveFile')->name('submit');
        Route::post('delete', 'HelpHotlineController@deleteFiles')->name('delete');
    });

    Route::prefix('saved-selection')->name('ss.')->group(function() {
        Route::get('/', 'ItemController@index')->name('index');
        Route::post('/note', 'ItemController@getNote')->name('get-note');
        Route::post('notes', 'ItemController@notes')->name('notes');
        Route::post('submit', 'ItemController@submit')->name('submit');
        Route::post('delete', 'ItemController@delete')->name('delete');
        Route::get('note/delete/{id}', 'ItemController@noteDelete')->name('note.del');
    });

    Route::prefix('help-hotline')->name('hh.')->group(function() {
        Route::get('/{type?}', 'HelpHotlineController@index')->name('index');
        Route::post('/', 'HelpHotlineController@submit')->name('submit');
    });

    Route::prefix('list')->name('list.')->group(function() {
        Route::post('submit', 'SavedListController@submit')->name('submit');
        Route::post('update', 'SavedListController@update')->name('update');

        Route::post('add-item', 'SavedListController@addToList')->name('add-item');
        Route::get('items/{listId}', 'SavedListController@getListItems')->name('list-items');
        Route::post('items/delete', 'SavedListController@deleteListItems')->name('delete-items');
        Route::get('find/{id}', 'SavedListController@findList')->name('find');
    });

});

Route::group(['middleware' => ['auth', '2FA', 'password_expired']], function() {
    Route::prefix('profile')->name('profile.')->group(function() {
        Route::get('/', 'ProfileController@index')->name('index');
        Route::post('update', 'ProfileController@update')->name('update');
        Route::post('profile', 'ProfileController@profile')->name('profile');

    });

    Route::prefix('update-password')
            ->namespace('\App\Http\Controllers')
            ->group(function(){
        Route::get('/', 'ProfileController@changePassword');
        Route::post('/', 'ProfileController@changePasswordSubmit');
    });
});

Auth::routes();

Route::redirect('/home', '/', 301);
