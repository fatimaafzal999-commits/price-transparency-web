<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repository\ElasticSearch;

use App\Models\SavedItem;

class HospitalController extends Controller
{
    private $elasticSearch;

    public function __construct(ElasticSearch $es)
    {
        $this->elasticSearch = $es;
    }

    public function hospitalSuggestion(Request $request)
    {
        $query = str_replace('%20', ' ', $request->get('query'));

        $result = $this->elasticSearch->hospitalSuggestion([
            'query' => $query
        ]);

        $hospitals = collect($result)->take(10);
        $hospitals = $hospitals->map(function($item) {
            return [
                'facility_name' => "{$item['facility_name']}, {$item['zip_code']}, {$item['state']}, {$item['city']}"
            ];
        });
        $hospitals = $hospitals->pluck('facility_name');

        return response()->json($hospitals, 200);
    }

    public function hospitalList(Request $request)
    {
        $query = str_replace('%20', ' ', $request->get('hospitalSearch'));
        // $query = $request->get('query') ?? '';
        $zip = $request->get('zip');
        $state = $request->get('state');
        $city = $request->get('city');

        if ($query == '') {
            return response()->json([
                'status' => 'success',
                'message' => ''
            ]);
        }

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

        $hospitals = $this->elasticSearch->hospitalGet([
            'query' => $query,
            'zip' => $zip,
            'state' => $state
        ]);

        $hospitals = collect($hospitals);
        $hospitals = view('pages._partials.hospitals-list', compact('hospitals', 'location', 'query'))->render();

        return response()->json($hospitals, 200);
    }

    public function find(Request $request, $id)
    {
        $hospital = $this->elasticSearch->hospitalFind([
            'id' => $id
        ]);


        $hospital = collect($hospital[0] ?? []);

        $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
            ->where('type', 'hospital')
            ->where('item_id', $hospital['facility_id'])
            ->count();

        $like = $request->get('like') == 'false' ? false : true;

        $hospital = view('pages._partials.hospital-detail-popup', compact('hospital', 'liked', 'like'))->render();

        return response()->json([
            'status' => 200,
            'data' => $hospital
        ], 200);
    }
    //
}
