<?php 

namespace App\Repository;

use App\Models\SaveList;
use App\Models\SaveListItem;

class SavedList
{
    public function getSavedList()
    {
        return SaveList::where('user_id', auth()->user()->id)->orderBy('created_at', 'DESC')->get();
    }

    public function submit($request, $listId = null)
    {
        $list = new SaveList;
        if (!is_null($listId)) {
            $list = SaveList::find($listId);
        }
        $list->name = $request->get('listName');
        $list->user_id = auth()->user()->id ?? 0;
        $list->save();

        return $list;
    }

    public function delete($id)
    {
        $list = SaveList::where('user_id', auth()->user()->id)->where('id', $id)->first();
        if (!is_null($list)) {
            SaveListItem::where('save_list_id', $id)->delete();
            $list->delete();

            return 200;
        }
        return 500;
    }

    public function addToList($request, $listId)
    {
        $list = SaveList::where('user_id', auth()->user()->id)->where('id', $listId)->first();
        if (!is_null($list)) {
            foreach ($request->get('items') as $key => $item) {
                $saveListItem = new SaveListItem;
                $saveListItem->save_list_id = $listId;
                $saveListItem->saved_item_id = $item['id'];
                $saveListItem->type = $item['type'];
                $saveListItem->save();
            }

            return 200;
        }
        else return 500;
    }

    public function getList($listId)
    {
        $list = SaveList::where('user_id', auth()->user()->id)->where('id', $listId)->first();
        return $list;
    }

    public function deleteListItem($itemId) 
    {
        $savedListItem = SaveListItem::find($itemId);
        $item = $savedListItem->list->where('user_id', auth()->user()->id)->first();
        if (!is_null($item)) {
            $savedListItem->delete();
            return 200;
        }
        return 500;
    }
}