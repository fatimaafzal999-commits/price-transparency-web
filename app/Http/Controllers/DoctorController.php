<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

use App\Models\SavedItem;

class DoctorController extends Controller
{
    //Setting listing path
    private $pageViewPath = 'pages.doctor-list-panel';

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request){
        $doctors = [];
        try{
            $doctors = Http::get(env('BACKEND_URL').'/api/v1/'.'doctor');

            //Check response handler
            $doctors = checkRequestResponse($doctors);
            if(!$doctors){
                // Request is failed
                Session::flash('error','Something went wrong while fetching data.');
                return view($this->pageViewPath, compact('doctors'));
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            Session::flash('error','Something went wrong.');
            return view($this->pageViewPath, compact('doctors'));
        }

        // Getting data obj from response
        $doctors = $doctors['data'];
        return view($this->pageViewPath, compact('doctors'));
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
    public function show($id)
    {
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
            return response()->json(['status' => false,'data' => '', 'message' => 'Something went wrong.']);
        }

        $doctor = $doctor['data'];

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'doctor')
            ->where('item_id', $doctor['id'] ?? 0)
            ->count();

        $like = request('like') ?? "true";

        // Getting data obj from response
        $doctor['view'] = view('pages.doctor-detail-popup', compact('doctor', 'liked', 'like'))->render();
        return response()->json(['status' => true,'data' => $doctor, 'message' => 'Doctor detail successfully retrieved.']);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function doctorHospitals($id)
    {
        $doctor = [];

        try{
            //Fetching data from APIs
            $doctor = Http::get(env('BACKEND_URL').'/api/v1/'."doctor/hospitals/$id");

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

        // Getting data obj from response
        $doctor = $doctor['data'];
//        $doctor = view('pages.doctor-detail-popup', compact('doctor'))->render();
        return response()->json(['status' => true,'data' => $doctor, 'message' => 'Doctor detail successfully retrieved.']);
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


    public function getListAjax(Request $request)
    {
        // return response()->json($request->all(), 200);
        $itemsPerPage = 100;
        $offset = ($request->page - 1) * $itemsPerPage;


        $zip = (int)$request->get('zip');
        $state = trim($request->get('state'));
        $city = $request->get('city');
        $radius = $request->get('radius');
        $sortBy = $request->get('sortBy') ?? null;
        $location = $request->get('location');

        $minPrice = $request->get('minPrice') ?? '0';
        $maxPrice = $request->get('maxPrice') ?? '99999';


        if($zip || $state || $city){
            $location = getZipCodeData($zip, $state, $city);
        }

        if(empty($location)){
            return response()->json([
                'error' => 'No Zip Code Found'
            ], 200);
        }

        $states = Http::get(env('BACKEND_URL').'/api/v1/'.'states/0');
        $states = checkRequestResponse($states);

        //Fetching data from APIs
        $doctors = Http::get(env('BACKEND_URL').'/api/v1/'.'doctor',[
            'zip' => empty($radius) ? $zip : '',
            'state' => empty($radius) ? $state : '',
            'doctor' => $request->get('docSearch'),
            'city' => $city,
            'radius' => $radius ?? 0,
            'lat' => $location['lat'] ?? 0,
            'lng' => $location['lng'] ?? 0,
            'sortBy' => $sortBy,
            'specialty' => $request->get('specialty') ?? '',
            'offset' => $offset,
            'itemsPerPage' => $itemsPerPage
        ]);
        $doctors = checkRequestResponse($doctors);

        // return response()->json($doctors, 200);

        $result = view('pages._partials.doctors-list', compact('doctors', 'location'))->render();
        $doctorsCount = count($doctors['data']) ?? 0;
        return response()->json([
            'doctorsCount' => $doctorsCount,
            'result' => $result
        ], 200);
    }
}
