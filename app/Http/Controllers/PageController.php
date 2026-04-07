<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

use App\Repository\ElasticSearch;

class PageController extends Controller
{
    private $elasticSearch;

    public function __construct(ElasticSearch $es)
    {
        $this->elasticSearch = $es;
    }


    public function home(Request $request){
        $categories = Http::get(env('BACKEND_URL')."/api/v1/cpt-category");
        $categories = checkRequestResponse($categories);
        $categories = $categories['data'] ?? [];
        $categories = collect($categories)->sortBy(function($item){
            return $item['category_name'] == 'Other' ? $item : false;
        });

        $usCity = $this->getZipCodeData();
        return view('pages.home', compact('usCity', 'categories'));
    }


    public function faqs(){
        return view('pages.faqs');
    }


    public function aboutUs(){
        return view('pages.about-us');
    }

    public function privacyPolicy(){
        return view('pages.privacy-policy');
    }

    public function termsofUse(){
        return view('pages.terms-of-use');
    }


    private function getZipCodeData(){
        set_time_limit(0);
        $file = public_path('zip_code_database.csv');
        return collect(csvToArray($file))->map(function ($row) {
            $zip = $row['zip'];
            if(strlen($zip) == 3) $zip = '00'.$zip;
            if(strlen($zip) == 4) $zip = '0'.$zip;
            return $row['city']. ', '. $row['state_id'] . ', ' . $zip;
        });
    }

    public function getCptCategoryChilds($parentId)
    {
        $categories = Http::get(env('BACKEND_URL')."/api/v1/cpt-category/{$parentId}");
        $categories = checkRequestResponse($categories);
        $categories = $categories['data'] ?? [];
        // $categories = collect($categories)->sortBy('category_name');

        $categories = collect($categories)->sortBy(function($item){
            return $item['category_name'] == 'Other' ? $item : false;
        });

        $categories = $categories->values();

        // dd($categories);

        return response()->json([
            'categories' => $categories->toArray()
        ], 200);
    }

    /**
     * Elastic Search Route
     */
    public function cdmSuggestion(Request $request)
    {
        $query = str_replace('%20', ' ', $request->get('query'));

        $result = $this->elasticSearch->cdmSuggestion([
            'query' => $query
        ]);

        $masterListDescriptions = $this->elasticSearch->cptCodeDescription([
            'query' => $query
        ]);

        $masterListDescriptions = collect($masterListDescriptions);
        $leastPriorityDescriptions = collect([]);
        // dd($masterListDescriptions);
        $masterListDescriptions = $masterListDescriptions->map(function($item) use ($leastPriorityDescriptions) {

            if(is_numeric(substr($item['cpt_code'], 0, 1))){
                return [
                    'description' => "<span class='master-list-highliter'>".trim($item['description'])."</span>"
                ];
            }
            $leastPriorityDescriptions->push(['description' => trim($item['description'])]);
            return ['description' => ''];
        })->where('description', '<>', '');

        $procedures = collect($result);
        $procedures = $procedures->map(function($item) {
            return [
                'description' => trim($item['description'])
            ];
        });

        $procedures->values()->all();
        $procedures = $procedures->take(10);
        $procedures = $leastPriorityDescriptions->merge($procedures);
        $procedures = $masterListDescriptions->merge($procedures);
        $procedures = $procedures->unique();
        $procedures->values()->all();

        return response()->json($procedures, 200);

    }

}
