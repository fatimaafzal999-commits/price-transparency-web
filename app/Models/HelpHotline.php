<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class HelpHotline extends Model
{
    use HasFactory;

    // protected $primaryKey = 'id';

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->belongsToMany(File::class, 'help_hotline_files', 'help_hotline_id', 'file_id');
    }

    public function hhFiles()
    {
        return $this->hasMany(HelpHotlineFile::class, 'help_hotline_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
