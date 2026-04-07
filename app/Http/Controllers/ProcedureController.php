<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\SavedItem;
use App\Repository\ElasticSearch;

class ProcedureController extends Controller
{
    //Setting listing path
    private $pageViewPath = 'pages.search-doc-and-procedure';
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
        $doctors = [];
        $savedProcedures = [];
        $location = [];
        $states = [];
        $cdms = [];
        $cdmsMap = [];

        try{

           $zip = (int)$request->get('zip');
           $state = trim($request->get('state'));
           $city = $request->get('city');
           $radius = $request->get('radius');
           $sortBy = $request->get('sortBy') ?? null;

           $minPrice = $request->get('minPrice') ?? '0';
           $maxPrice = $request->get('maxPrice') ?? '99999';

           $clinicType = $request->get('clinicType') ?? '';


            if($zip || $state || $city){
                $location = getZipCodeData($zip, $state, $city);
            }

            /**
             * Added for only Medication
             */
            if ($request->get('type') == 'medication') {
                $location = [
                    "zip" => "94040",
                    "lat" => "37.38058",
                    "lng" => "-122.08535",
                    "city" => "Mountain View",
                    "state_id" => "CA",
                    "state_name" => "California",
                    "county_fips" => "6085",
                ];
            }
            

            if(empty($location)){
                Session::flash('error','No zip code found.');
                return redirect('/');
            }

            $states = Http::get(env('BACKEND_URL').'/api/v1/states/0');
            $states = checkRequestResponse($states);

            if (auth()->check()){
                $savedProcedures = SavedItem::where('user_id', auth()->user()->id)->where('type', 'procedure')->get();
            }
            // Getting data obj from response
            $doctors = isset($doctors['data']) ? $doctors['data'] : [];
            $states = isset($states['data']) ? $states['data'] : [];
            return view($this->pageViewPath, compact('savedProcedures','location', 'states'));

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            Session::flash('error','Something went wrong.');
            return view($this->pageViewPath, compact('savedProcedures','location', 'states'));
        }


        return view($this->pageViewPath, compact('savedProcedures', 'location', 'states'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $procedure = [];
        $hospitals = [];

        try{
            //Fetching data from APIs
            $procedure = Http::get(env('BACKEND_URL').'/api/v1/'."procedure/" . $id);
            $hospitals = Http::get(env('BACKEND_URL').'/api/v1/'.'get-hospitals-by-procedure',[
                'zip' => $request->get('zip'),
                'state' => $request->get('state'),
                'procedure' => $id,
            ]);

            //Check response handler
            $procedure = checkRequestResponse($procedure);
            $hospitals = checkRequestResponse($hospitals);

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['status' => false,'data' => '', 'message' => 'Something went wrong.']);
        }

        // Getting data obj from response
        $procedure = $procedure['data'] ?? [];
        $hospitals = $hospitals['data'] ?? [];

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
                                ->where('type', 'procedure')
                                ->where('item_id', $procedure['id'])
                                ->count();



        $procedure = view('pages.procedure-detail-popup', compact('procedure','hospitals', 'liked'))->render();
        return response()->json(['status' => true,'data' => $procedure, 'message' => 'Procedure detail successfully retrieved.']);
    }


    public function procedureDetail(Request $request, $id)
    {
        $procedure = [];
        $hospitals = [];

        try{
            //Fetching data from APIs
            $procedure = Http::get(env('BACKEND_URL')."/api/v1/procedure-detail/{$id}?insurance=true");
            $hospitals = Http::get(env('BACKEND_URL')."/api/v1/get-hospitals-by-procedure",[
                'zip' => $request->get('zip'),
                'state' => $request->get('state'),
                'procedure' => $id,
            ]);



            //Check response handler
            $procedure = checkRequestResponse($procedure);
            $hospitals = checkRequestResponse($hospitals);

             if(!$procedure){
                 // Request is failed
                 return response()->json(['status' => false,'data' => '', 'message' => 'Procedure is missing or something went wrong.']);
             }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['status' => false,'data' => '', 'message' => 'Something went wrong.']);
        }

        // Getting data obj from response
        $procedure = $procedure['data'] ?? [];
        $hospitals = $hospitals['data'] ?? [];

        if (empty($procedure)) {
            return response()->json(['status' => false,'data' => '', 'message' => 'Procedure is missing or something went wrong.']);
        }

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'procedure')
            ->where('item_id', $procedure['id'])
            ->count();

        $like = request('like') ?? "true";

        $procedure = view('pages.procedure-detail-popup', compact('procedure','hospitals', 'liked', 'like'))->render();
        return response()->json(['status' => true,'data' => $procedure, 'message' => 'Procedure detail successfully retrieved.']);
    }

    public function procedureList(Request $request)
    {
        $procedure = [];

        try{

            $proc = $request->get('procedure_id');
            $lat = $request->get('lat');
            $lng = $request->get('lng');
            $radius = $request->get('radius');
            $city = $request->get('city');
            $address = $request->get('address');
            $zipcode = $request->get('zipcode');
            //Fetching data from APIs
            $procedure = Http::get(env('BACKEND_URL').'/api/v1/'."procedure-list/$proc/$lat/$lng/$radius/$city/$address/$zipcode");

            //Check response handler
            $procedure = checkRequestResponse($procedure);
            if(!$procedure){
                // Request is failed
                return response()->json(['status' => false,'data' => '', 'message' => 'Procedure is missing or something went wrong.']);
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['status' => false,'data' => '', 'message' => 'Something went wrong.']);
        }

        // Getting data obj from response
        $procedure = $procedure['data'];
//        $procedure = view('pages.procedure-detail-popup', compact('procedure'))->render();
        return response()->json(['status' => true,'data' => $procedure, 'message' => 'Procedure detail successfully retrieved.']);
    }

    public function getStateCities($state_name){

        $state_id = ($state_name) ? $state_name : 0;

        $cities = Http::get(env('BACKEND_URL').'/api/v1/'."states/$state_id");
        $cities = checkRequestResponse($cities);
        $cities = isset($cities['data']) ? $cities['data'] : [];

        /*foreach ($cities as $city){
            $records[] = '<option value="'.$city['lat'].','.$city['lng'].','.$city['city'].'">'.$city['city'].'</option>';
        }*/
        $options = view('pages.select-dropdown-filter', compact('cities'))->render();
        return response()->json(['status' => true,'data' => $options, 'message' => 'States detail successfully retrieved.']);
    }

    public function getProcedureComparison(Request $request,$id){
        $distance = $request->get('distance');
        $rating = $request->get('rating');
        $price = $request->get('price');
        $tableId = $request->get('tableId');

        // dd([
        //     $distance,
        //     $rating,
        //     $price,
        //     $tableId,
        //     $request->get('device')
        // ]);

        $procedures = Http::get(env('BACKEND_URL')."/api/v1/get-procedure-comparison",[
            'procedure' => $id,
            'distance' => 'distance',
            'rating' => $rating,
            'price' => $price,
            'latitude' => $request->get('latitude'),
            'longitude' => $request->get('longitude'),
        ]);
        $procedures = checkRequestResponse($procedures);
        $procedures = $procedures['data'] ?? [];


        $savedProcedures = SavedItem::where('user_id', auth()->user()->id ?? 0)
        ->where('type', 'procedure')
        ->get();

        $procedures = collect($procedures)->unique(function($item) {
            return $item['description'] . $item['procedure_cost'] . $item['facility_id'];
        });
        $facilityProcedures = collect($procedures)->groupBy('facility_id');


        if ($request->get('device') == 'mobile') {
            $procedures = view('pages.comparison-popup-mobile', compact('savedProcedures', 'facilityProcedures','id','distance','price','rating','tableId'))->render();
        }
        else {
            $procedures = view('pages.comparison-popup', compact('savedProcedures', 'facilityProcedures','id','distance','price','rating','tableId'))->render();
        }
        return response()->json(['status' => true,'data' => $procedures, 'message' => 'List successfully retrieved.']);
    }

    public function getProcedureDetailsById(Request $request, $id)
    {
        $procedure = [];
        $minProcedure = [];
        $minProcedureId = $request->get('minProcedure') ?? '';

        try{
            //Fetching data from APIs
            $procedure = Http::get(env('BACKEND_URL').'/api/v1/'."procedure-detail/" . $id);

            if ($minProcedureId != 'undefined' && $minProcedureId != '') {
                $minProcedure = Http::get(env('BACKEND_URL').'/api/v1/'."procedure-detail/" . $minProcedureId);
                $minProcedure = checkRequestResponse($minProcedure);

            }


            //Check response handler
            $procedure = checkRequestResponse($procedure);

            if(!$procedure){
                // Request is failed
                return response()->json(['status' => false,'data' => '', 'message' => 'Procedure is missing or something went wrong.']);
            }

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['status' => false,'data' => '', 'message' => 'Something went wrong.']);
        }

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'procedure')
            ->where('item_id', $id)
            ->count();


        // Getting data obj from response
        $procedure = $procedure['data'] ?? [];
        $minProcedure = $minProcedure['data'] ?? [];

        if (empty($procedure)) {
            return response()->json(['status' => false,'data' => '', 'message' => 'Procedure is missing or something went wrong.']);
        }

        $result = view('pages.comparison-popup-procedure-portion', compact('procedure', 'liked', 'minProcedure'))->render();

        if ($request->get('device') == 'mobile') {
            $sameFacilityProcedure = view('pages._partials.same-facility-procedure-mobile', compact('procedure', 'minProcedure'))->render();
        }
        else {
            $sameFacilityProcedure = view('pages._partials.same-facility-procedure', compact('procedure', 'minProcedure'))->render();
        }
    


        return response()->json([
            'status' => true,
            'data' => $result,
            'procedure' => $procedure,
            'minProcedure' => $minProcedure,
            'sameFacilityProcedure' => $sameFacilityProcedure,
            'message' => 'Procedure detail successfully retrieved.'
        ]);
    }

    public function getProceduresAjaxList(Request $request)
    {
        $hospitals = [];
        $savedProcedures = [];
        $location = [];
        $states = [];
        $cdms = [];
        $cdmsMap = [];
        $procedures = [];

        try {

            $zip = (int)$request->get('zip');
            $state = trim($request->get('state'));
            $city = $request->get('city');
            $radius = $request->get('radius');
            $sortBy = $request->get('sortBy') ?? null;

            $minPrice = $request->get('minPrice') ?? '0';
            $maxPrice = $request->get('maxPrice') ?? '99999';

            $clinicType = $request->get('clinicType') ?? '';

            $clinicType = str_replace("+", " ", $clinicType);

            if ($zip || $state || $city) {
                $location = getZipCodeData($zip, $state, $city);
            }

            if (empty($location)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No Zip Code Found',
                    'location' => $location
                ], 200);
            }


            $cdms = $this->elasticSearch->cdmSearch([
                'query' => $request->get('procedureSearch'),
                'zip' => $zip,
                'state' => $state,
                'clinicType' => $request->get('clinicType') ?? '',
                'radius' => $radius
            ]);

            $cdms = collect($cdms);
            $cdms = $cdms->unique('id');
            $cdms->all();
            $cdms = collect($cdms);


            if (!is_null($sortBy)) {
                if ($sortBy == 'atoz')
                    $cdms = $cdms->sortBy('description');
                else if ($sortBy == 'ztoa')
                    $cdms = $cdms->sortByDesc('description');
                else if ($sortBy == 'price') {
                    $cdms = $cdms->whereBetween('price', [$minPrice, $maxPrice])->sortBy('price');
                    $cdms->all();
                }

            }

            $cdms = $cdms->where('code', '<>', null);

            $cdmsMap = $cdms;
            $procedures = $cdms->pluck('id');
            $cdms = $cdms->groupBy('description');

            $relatedProcedures = [];
            $relatedProceduresCount = 0;

            $query = str_replace('%20', ' ', $request->get('procedureSearch'));
            $relatedProcedures = $this->elasticSearch->relatedProcedures([
                'query' => $request->get('procedureSearch'),
                'zip' => $zip,
                'state' => $state,
            ]);

            $relatedProcedures = collect($relatedProcedures);
            $relatedProcedures = $relatedProcedures->unique('id');
            $relatedProcedures->all();
            $relatedProcedures = collect($relatedProcedures)->whereNotIn('id', $procedures);
            $relatedProcedures = $relatedProcedures->where('code', '<>', null);
            $relatedProceduresCount = $relatedProcedures->count();
            if ($relatedProceduresCount > 0) {
                $cdmsMap = $cdmsMap->merge($relatedProcedures);
            }
            $relatedProcedures = $relatedProcedures->groupBy(function ($item, $key) {
                return trim($item['description']);
            });

            if (auth()->check()){
                $savedProcedures = SavedItem::where('user_id', auth()->user()->id)->where('type', 'procedure')->get();
            }
            // Getting data obj from response
            $doctors = isset($doctors['data']) ? $doctors['data'] : [];

            $result = view('pages._partials.procedures-list', compact('cdms', 'cdmsMap', 'location'))->render();
            $relatedProceduresView = view('pages._partials.related-procedures-list', compact('relatedProcedures', 'location'))->render();

            return response()->json([
                'status' => 'success',
                'message' => 'Procedure list loaded',
                'data' => $result,
                'relatedProcedures' => $relatedProceduresView,
                'relatedProceduresCount' => $relatedProceduresCount,
                'proceduresCount' => ($cdms->count() ?? count($cdms) ?? 0),
                'test' => '',
            ], 200);

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            // dd($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong...'
            ], 200);
        }
    }

    public function geoBoxHospitals(Request $request)
    {
        $hospitals = $this->elasticSearch->geoBoundingBoxProcedures([
            'ne_lat' => $request->get('neLat'),
            'ne_lon' => $request->get('neLon'),
            'sw_lat' => $request->get('swLat'),
            'sw_lon' => $request->get('swLon'),
            'query' => $request->get('query'),
            'zip' => $request->get('zip')
        ]);

        $result = collect($hospitals)->map(function($row) {
            return [
                'id' => $row['facility_id'],
                'name' => $row['facility_name'],
                'location' => $row['location'],
                'initials' => hospitalInitials($row['facility_name'])
            ];
        });

        $view = view('pages._partials.geo-bounding-hospitals', compact('hospitals'))->render();

        return response()->json([
            'result' => $result->toArray(),
            'view' => $view
        ], 200);
    }

    /**
     * Insurance EXTRA pages
     */
    public function getInsuranceData(Request $request) 
    {
        $request->validate([
            'cpt' => 'nullable|string'
        ]);

        $states = getStates();

        if (!is_null($request->get('cpt'))) {

            $text = $request->get('cpt');
            $state = $request->get('state') ?? '';

            // $zipData = getZipCodeData(null, $state);

            // dd($zipData);
           
            if ($request->get('searchType') == 'procedure') {
                $proc = $this->elasticSearch->cdmSuggestion([
                    'query' => $request->get('cpt')
                    // 'zip' => $zipData['zip'] ?? '94040',
                    // 'state' => $state,
                ]);   

                $proc = collect($proc)->where('code', '<>', "");
                $text = $proc->first()['code'] ?? null;
            }

            
            if (is_null($text)) {
                $request->session()->flash('message', 'Your search does not match any cpt code');
                return redirect()->back();
            }

            $state = \strtolower($state);

            $insuranceData = Http::get(env('BACKEND_URL')."/api/v1/insurance-data/{$text}?state={$state}");
            $insuranceData = checkRequestResponse($insuranceData);

            return view('pages.insurance-data')->with([
                'insuranceData' => $insuranceData,
                'states' => $states
            ]);

        }
        
        return view('pages.insurance-data')->with([
            'states' => $states
        ]);
    }

}
