<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SavedItem;
use App\Repository\Procedure;
use App\Repository\ElasticSearch; //ElasticSearch
use App\Repository\SavedList;
use Toastr;
use Crypt;

class ItemController extends Controller
{
    protected $elasticSearch;
    protected $savedList;

    public function __construct(ElasticSearch $es, SavedList $savedList) 
    {
        $this->elasticSearch = $es;
        $this->savedList = $savedList;
    }

    public function index()
    {
        $savedDoctors = SavedItem::where('user_id', auth()->user()->id)->where('type', 'doctor')->get();
        $savedProcedures = SavedItem::where('user_id', auth()->user()->id)->where('type', 'procedure')->get();
        $savedHospitals = SavedItem::where('user_id', auth()->user()->id)->where('type', 'hospital')->get();
        $savedMedications = SavedItem::where('user_id', auth()->user()->id)->where('type', 'medication')->get();
        $savedLists = $this->savedList->getSavedList();



        // dd([$savedDoctors, $savedProcedures]);

        return view('pages.saved-selection')->with([
            'savedDoctors' => $savedDoctors,
            'savedProcedures' => $savedProcedures,
            'savedHospitals' => $savedHospitals,
            'savedMedications' => $savedMedications,
            'savedLists' => $savedLists
        ]);
    }

    public function submit(Request $request)
    {
        if ($request->type == 'procedure') {

            $procedure = Procedure::exist($request->get('procedureId'));
            // return response()->json($procedure, 200);

            if (count($procedure) <= 0) {
                return response()->json([
                    'status' => 204,
                    'message' => 'Item doesn\'t exist'
                ], 404);
            }

            $savedItems = SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $procedure['id'] ?? 0)->count();
            if ($savedItems > 0) {
                SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $procedure['id'] ?? 0)->delete();
                return response()->json([
                    'status' => 201,
                    'message' => 'Item has been removed successfully'
                ], 200);
            }

            $item = new SavedItem;
            $item->user_id = auth()->user()->id ?? 0;
            $item->item_id =$procedure['id'] ?? null;
            $item->item_data = json_encode($procedure);
            $item->type = strip_tags($request->type);
            $item->save();

            return response()->json([
                'status' => 200,
                'message' => 'Item has been saved successfully'
            ], 200);
        }
        else if ($request->type == 'doctor') {
            $doctorInfo = json_decode($request->get('data'));

            $savedItems = SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $doctorInfo->id ?? 0)->count();
            // dd($savedItems);
            if ($savedItems > 0) {
                SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $doctorInfo->id ?? 0)->delete();
                return response()->json([
                    'status' => 201,
                    'message' => 'Item has been removed successfully'
                ], 200);
            }


            $item = new SavedItem;
            $item->user_id = auth()->user()->id ?? 0;
            $item->item_id = $doctorInfo->id ?? 0;
            $item->item_data = $request->data;
            $item->type = strip_tags($request->type);
            $item->save();

            return response()->json([
                'status' => 200,
                'message' => 'Item has been saved successfully'
            ], 200);
        }
        else if ($request->type == 'hospital') {

            $hospitalData = $this->elasticSearch->hospitalFind([
                'id' => $request->get('itemId')
            ]);

            $hospitalData = collect($hospitalData[0] ?? []);

            if (is_null($hospitalData)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Something went wrong, Please try again later'
                ], 400);
            }

            $savedItems = SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $hospitalData['facility_id'] ?? 0)->count();
            // dd($savedItems);
            if ($savedItems > 0) {
                SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $hospitalData['facility_id'] ?? 0)->delete();
                return response()->json([
                    'status' => 201,
                    'message' => 'Item has been removed successfully'
                ], 200);
            }


            $item = new SavedItem;
            $item->user_id = auth()->user()->id ?? 0;
            $item->item_id = $hospitalData['facility_id'] ?? 0;
            $item->item_data = json_encode($hospitalData);
            $item->type = strip_tags($request->type);
            $item->save();

            return response()->json([
                'status' => 200,
                'message' => 'Item has been saved successfully'
            ], 200);
        }
        else if ($request->type == 'medication') {
            $medicationData = $this->elasticSearch->medicationFind([
                'key' => 'product_id',
                'value' => $request->get('itemId')
            ]);

            $medicationData = $medicationData[0] ?? null;

            if (is_null($medicationData)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Something went wrong, Please try again later'
                ], 400);
            }

            $savedItems = SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $medicationData['product_id'] ?? 0)->count();
            
            if ($savedItems > 0) {
                SavedItem::where('user_id', auth()->user()->id ?? 0)->where('item_id', $medicationData['product_id'] ?? 0)->delete();
                return response()->json([
                    'status' => 201,
                    'message' => 'Item has been removed successfully'
                ], 200);
            }

            $item = new SavedItem;
            $item->user_id = auth()->user()->id ?? 0;
            $item->item_id = $medicationData['product_id'] ?? 0;
            $item->item_data = json_encode($medicationData);
            $item->type = strip_tags($request->type);
            $item->save();

            return response()->json([
                'status' => 200,
                'message' => 'Item has been saved successfully'
            ], 200);
        }

    }

    public function getNote(Request $request) {
        $note = SavedItem::where('id', decrypt($request->get('id')))->where('user_id', auth()->user()->id)->first(['notes']);
        return response()->json($note, 200);
    }

    public function notes(Request $request)
    {
        try {
            $item = SavedItem::where('id', decrypt($request->id))->where('user_id', auth()->user()->id)->first();
            if ($item) {
                $item->notes = strip_tags($request->notes);
                $item->save();
            }
            else {
                Toastr::error('You are not authorized');
                return redirect()->back();    
            }

        } catch (\Throwable $th) {
            Toastr::error('something went wrong...');
            return redirect()->back();
        }

        Toastr::success('Item Note saved successfully');
        return redirect('saved-selection?t='.$item->type);
    }

    public function noteDelete($noteId) {
        try {
            $itemId = Crypt::decrypt($noteId);
            $item = SavedItem::where('id', $itemId)->where('user_id', auth()->user()->id)->first();
            $item->notes = '';
            $item->save();

        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404);
        }


        Toastr::success('Item Note cleared successfully');
        return redirect('saved-selection?t='.$item->type);
    }

    public function delete(Request $request)
    {
        // dd($request->all());
        $type = $request->get('type');
        if (!is_null($type) && $type == 'shoppinglist') {
            if (count($request->item) > 0) {
                foreach ($request->item as $item) {
                    try {
                        $item = Crypt::decrypt($item);
                        $code = $this->savedList->delete($item);
                        if ($code == 500) {
                            Toastr::error('List deletion failed');
                        }
                    } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
                        Toastr::error('Not found');
                    }
                }
    
                Toastr::success('Selected list removed from your shopping lists successfully');
                return redirect()->back();
            }
        }
        else {
            if (count($request->item) > 0) {
                foreach ($request->item as $item) {
                    SavedItem::where('id', $item)->where('user_id', auth()->user()->id)->delete();
                }
    
                Toastr::success('Selected items removed from your list successfully');
                return redirect()->back();
            }
        }
        
        Toastr::error('something went wrong...');
        return redirect()->back();
    }
}
