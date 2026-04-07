<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use App\Repository\ElasticSearch;

use App\Models\SavedItem;


class MedicationController extends Controller
{
    protected $elasticSearch;

    public function __construct(ElasticSearch $es)
    {
        $this->elasticSearch = $es;
    }

    public function medicationList(Request $request)
    {
        $location = [];
        $query = str_replace('%20', ' ', $request->get('medicationSearch'));
        $zip = $request->get('zip');
        $state = $request->get('state');
        $city = $request->get('city');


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


        if ($query == '') {
            return response()->json([
                'status' => 'success',
                'message' => 'Please, enter some text!',
                'location' => $location
            ]);
        }



        $medications = $this->elasticSearch->getNdcList([
            'query' => $query
        ]);

        $medicationsSecList = $this->elasticSearch->medicationSingleFind([
            'query' => $query
        ]);

        $medications = collect($medications);

        $medicationsSecList = collect($medicationsSecList)->map(function($item) use ($medications) {
            if ($medications->where('product_id', $item['product_id'])->count() == 0) {
                return $item;
            }
        });



        // dd([$medications, $medicationsSecList]);

        $medications = collect($medications)->groupBy('medicine_name');

        $medicineGroups = $medications->map(function($it) {
            return collect($it)->groupBy(function($item) {
                return "{$item['proprietary_name']}-{$item['non_proprietary_name']}-{$item['route_name']}";
            });
        });

   
        $medicationsSecList = $medicationsSecList->groupBy(function($item) {
            $pname = $item['proprietary_name'] ?? '';
            $npname = $item['non_proprietary_name'] ?? '';
            $sname = $item['route_name'] ?? '';
            return "{$pname}-{$npname}-{$sname}";
        });

        //  dd($medications);


        $medicationsResult = view('pages._partials.medication-list', compact('medicineGroups', 'query', 'location', 'medicationsSecList'))->render();
        $medicationsCount = count($medications) ?? 0;

        return response()->json([
            'result' => $medicationsResult
        ], 200);
    }

    public function findMedication(Request $request, $id)
    {
        $medications = Http::get(env('BACKEND_URL').'/api/v1/medication-find',[
            'id' => $id
        ]);
        $medication = checkRequestResponse($medications);
    
        $medication = $medication['data'] ?? [];
        $medication = collect($medication)->first();

        if (count($medication['products']) > 0) {
            foreach ($medication['products'] as $key => $product) {
                $medication['products'][$key]['liked'] = SavedItem::where('user_id', auth()->user()->id ?? 0)
                    ->where('type', 'medication')
                    ->where('item_id', $product['product_id'])
                    ->count();
            }
        }

        // dd($medication);

        // $liked = SavedItem::where('user_id', auth()->user()->id ?? 0)
        //     ->where('type', 'medication')
        //     ->where('item_id', $medication['product_id'])
        //     ->count();

        $like = $request->get('like') == 'false' ? false : true;
        $drugTier = $request->get('drugTier');

        $result = view('pages._partials.medication-detail-popup', compact('medication', 'like', 'drugTier'))->render();

        return response()->json([
            'status' => true,
            'data' => $result
        ], 200);
    }
}
