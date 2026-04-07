<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

use App\Models\SavedItem;

use App\Repository\ElasticSearch;

class ClinicController extends Controller
{
    //Setting listing path
    private $pageViewPath = 'pages.clinic';
    protected $elasticSearch;

    public function __construct(ElasticSearch $es)
    {
        $this->elasticSearch = $es;
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request){
        $clinics = []; 
        try{
            $clinics = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->get(env('BACKEND_URL').'/api/v1/'.'clinic');

            //Check response handler
            $clinics = checkRequestResponse($clinics);

            if(!$clinics){
                // Request is failed
                return view($this->pageViewPath, compact('clinics'))->with('error', 'Something went wrong while fetching data.');
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return view($this->pageViewPath, compact('clinics'))->with('error', $exception->getMessage());
        }

        return view($this->pageViewPath, compact('clinics'))->with('message', 'Something went wrong while fetching data.');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $clinic = [];
        $doctors = [];
        $procedures = [];

        $like = $request->get('like') == 'false' ? false : true;
        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'hospital')
            ->where('item_id', $id)
            ->count();



        try{
            //Fetching data from APIs
            $clinic = Http::get(env('BACKEND_URL').'/api/v1/'."clinic/$id");
            $doctors = Http::get(env('BACKEND_URL').'/api/v1/'."clinic_doctor/$id");

            //Check response handler
            $clinic = checkRequestResponse($clinic);
            $doctors = checkRequestResponse($doctors);

            if(!$clinic || !$doctors){
                // Request is failed
                return view($this->pageViewPath, compact('clinic','doctors', 'procedures'));
            }


            // Getting data obj from response
            $clinic = $clinic['data'] ?? [];
            $doctors = $doctors['data'] ?? [];
            $procedures = $procedures['data'] ?? [];

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return view($this->pageViewPath, compact('clinic', 'doctors', 'procedures'));
        }

        return view($this->pageViewPath, compact('clinic','doctors', 'procedures', 'like', 'liked'));
    }

    public function getClinicProcedures($id, $page = 0)
    {
        $procedures = [];
        try {
            $procedures = Http::get(env('BACKEND_URL')."/api/v1/clinic_procedure_new/{$id}/{$page}");
            $procedures = checkRequestResponse($procedures);

            // dd($procedures);

            if (!empty($procedures['data'])) {
                foreach ($procedures['data'] as $key => $procedure) {
                    $procedures['data'][$key]['liked'] = SavedItem::where('user_id', auth()->user()->id ?? 0)
                        ->where('type', 'procedure')
                        ->where('item_id', $procedure['id'])
                        ->count();
                }
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json([
                'status' => 500,
                'message' => 'something went wrong...'
            ], 200);
        }




        return response()->json([
            'status' => 200,
            'procedures' => $procedures
        ], 200);

    }

    public function getClinicProceduresTypeAhead(Request $request, $id)
    {
        $procedures = [];
        try {
            $procedures = $this->elasticSearch->clinicProcedures([
                'id' => $id,
                'query' => $request->get('query')
            ]);

            $procedures = collect($procedures)->pluck('description');

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json([
                'status' => 500,
                'message' => 'something went wrong...'
            ], 200);
        }

        return response()->json([
            'status' => 200,
            'procedures' => $procedures
        ], 200);

    }

    public function getClinicProceduresByQuery(Request $request)
    {
        $id = $request->get('clinicId');
        $que = $request->get('query');

        $procedures = [];
        try {
            $procedures = Http::post(env('BACKEND_URL').'/api/v1/'."clinic_procedure_by_query", [
                'clinicId' => $id,
                'procedureQuery' => $que
            ]);

            $procedures = checkRequestResponse($procedures);
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json([
                'status' => 500,
                'message' => 'something went wrong...'
            ], 200);
        }

        return response()->json([
            'status' => 200,
            'procedures' => $procedures
        ], 200);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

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

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function doctorsList($id)
    {
        $doctors = [];

        try{
            //Fetching data from APIs
            $doctors = Http::get(env('BACKEND_URL').'/api/v1/'."clinic_doctor/$id");

            //Check response handler
            $doctors = checkRequestResponse($doctors);

            if(!$doctors){
                // Request is failed
                return view('pages.doctor', compact('doctors'));
            }

        }catch (\Exception $exception){
            dd($exception);
            Log::error($exception->getMessage());
            return view('pages.doctor', compact('doctors'));
        }

        // Getting data obj from response
        $doctors = $doctors['data'];
        return view('pages.doctor', compact('doctors'));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function seeAll($id)
    {
        $doctors = [];

        try{
            //Fetching data from APIs
            $doctors = Http::get(env('BACKEND_URL').'/api/v1/'."clinic_doctor/$id");

            //Check response handler
            $doctors = checkRequestResponse($doctors);

            if(!$doctors){
                // Request is failed
                Session::flash('error','Something went wrong.');
                return view('pages.doctor-info-detail', compact('doctors'));
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            Session::flash('error','Something went wrong.');
            return view('pages.doctor-info-detail', compact('doctors'));
        }

        // Getting data obj from response
        $doctors = $doctors['data'] ? $doctors['data'] : [];
        return view('pages.doctor-info-detail', compact('doctors'));
    }

    public function clinicDoctorsPopup($id){
        $doctor = [];

        try{
            //Fetching data from APIs
            $doctor = Http::get(env('BACKEND_URL').'/api/v1/'."doctor/$id");

            //Check response handler
            $doctor = checkRequestResponse($doctor);
            if(!$doctor){
                // Request is failed
                return response()->json(['status' => false,'data' => '', 'message' => 'Doctor is missing or something went wrong.']);
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['status' => false,'data' => '', 'message' => $exception->getMessage()]);
        }

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'doctor')
            ->where('item_id', $doctor['id'] ?? 0)
            ->count();

        // Getting data obj from response
        $doctor = $doctor['data'];
        $doctor = view('pages.clinic-doctor-detail-popup', compact('doctor', 'liked'))->render();
        return response()->json(['status' => true,'data' => $doctor, 'message' => 'Doctor detail successfully retrieved.']);
    }
}
