<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Repository\SavedList;

use Toastr;
use Crypt;

class SavedListController extends Controller
{
    protected $savedList;

    public function __construct(SavedList $savedList)
    {
        $this->savedList = $savedList;
    }

    public function submit(Request $request)
    {
        $request->validate([
            'listName' => 'required|string'
        ]);

        $this->savedList->submit($request);

        Toastr::success('List created successfully');
        return redirect("/saved-selection?t=shoppinglist");
        
    }

    public function update(Request $request)
    {
        $request->validate([
            'listName' => 'required|string',
            'listId' => 'required|string'
        ]);

        try {
            $decrypted = Crypt::decrypt($request->get('listId'));
            $this->savedList->submit($request, $decrypted);

            Toastr::success('List updated successfully');
            return redirect("/saved-selection?t=shoppinglist");
        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404);
        }
    }


    public function findList($listId)
    {
        try {
            $id = Crypt::decrypt($listId);
            $list = $this->savedList->getList($id);
            return response()->json([
                'list' => $list,
                'listId' => $listId
            ], 200);

        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(404);    
        }
    }

    public function addToList(Request $request)
    {
        // dd($request->all());
        try {
            $listId = Crypt::decrypt($request->get('listId'));
            $code = $this->savedList->addToList($request, $listId);
            if ($code == 500) {
                return response()->json([
                    'message' => 'Something went wrong..'
                ], 500);    
            }
        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json([
                'message' => 'Invalid list id'
            ], 200);
        }

        return response()->json([
            'message' => 'Items added to list successfully'
        ], 200);    
    }

    public function getListItems($listId) 
    {
        try {
            $listId = Crypt::decrypt($listId);
            $list = $this->savedList->getList($listId);

            $items = view('pages._partials.save-list-item', compact('list'))->render();
            return response()->json([
                'result' => $items
            ], 200);
            
        } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json([
                'message' => 'Invalid list id'
            ], 200);
        }
    }

    public function deleteListItems(Request $request)
    {
        // dd($request->all());
        foreach ($request->get('items') as $item) {
            try {
                $item = Crypt::decrypt($item);
                $this->savedList->deleteListItem($item);

            } catch (Illuminate\Contracts\Encryption\DecryptException $e) {
                return response()->json([
                    'message' => '404 Not Found'
                ], 404);
            }
        }

        return response()->json([
            'message' => 'Selected items deleted successfully'
        ], 200);
    }
}
