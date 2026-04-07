<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaveList extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(SaveListItem::class, 'save_list_id');
    }
}
