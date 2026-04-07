<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaveListItem extends Model
{
    use HasFactory;

    public function detail()
    {
        return $this->belongsTo(SavedItem::class, 'saved_item_id');
    }

    public function list()
    {
        return $this->belongsTo(SaveList::class, 'save_list_id');
    }
}
